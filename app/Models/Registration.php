<?php

namespace App\Models;

class Registration extends Model
{
    private ?array $championshipColumns = null;

    public function create(array $data): int
    {
        $sql = 'INSERT INTO registrations
            (championship_id, user_id, name, phone, email, team, category, city, cpf, notes, proof_file, status, registration_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        if ($this->db->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'pgsql') {
            $sql .= ' RETURNING id';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['championship_id'], $data['user_id'], $data['name'], $data['phone'], $data['email'],
            $data['team'], $data['category'], $data['city'], $data['cpf'], $data['notes'], $data['proof_file'],
            $data['status'] ?? 'pendente', $data['registration_type'] ?? 'individual',
        ]);
        if ($this->db->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'pgsql') {
            return (int) $stmt->fetchColumn();
        }
        return (int) $this->db->lastInsertId();
    }

    public function existsForUser(int $championshipId, int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM registrations WHERE championship_id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$championshipId, $userId]);
        return (bool) $stmt->fetch();
    }

    public function findDetails(int $id): ?array
    {
        $pixReceiverCitySelect = $this->championshipHasColumn('pix_receiver_city')
            ? 'c.pix_receiver_city'
            : 'c.city AS pix_receiver_city';
        $stmt = $this->db->prepare(
            'SELECT r.*, c.name AS championship_name, c.registration_fee, c.requires_payment,
             c.registration_fee AS championship_registration_fee,
             c.requires_payment AS championship_requires_payment,
             c.pix_key, c.pix_key_type, c.pix_holder_name, ' . $pixReceiverCitySelect . ', c.pix_instructions, c.email_contato,
             c.modality, c.category AS championship_category, c.organizer_id, s.name AS sport_name,
             p.status AS payment_status, p.amount AS payment_amount, p.receipt_file AS receipt_path,
             p.rejection_reason AS review_notes
             FROM registrations r
             JOIN championships c ON c.id = r.championship_id
             JOIN sports s ON s.id = c.sport_id
             LEFT JOIN registration_payments p ON p.registration_id = r.id
             WHERE r.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function byUser(int $userId): array
    {
        $pixReceiverCitySelect = $this->championshipHasColumn('pix_receiver_city')
            ? 'championships.pix_receiver_city'
            : 'championships.city AS pix_receiver_city';
        $championshipWhatsappSelect = $this->championshipHasColumn('whatsapp_contato')
            ? 'championships.whatsapp_contato AS championship_whatsapp_contato'
            : 'NULL AS championship_whatsapp_contato';
        $stmt = $this->db->prepare(
            'SELECT r.*, championships.name AS championship_name, championships.event_date, championships.status AS championship_status,
             championships.requires_payment AS championship_requires_payment,
             championships.registration_fee AS championship_registration_fee,
             ' . $championshipWhatsappSelect . ',
             championships.pix_key, championships.pix_key_type, championships.pix_holder_name, ' . $pixReceiverCitySelect . ',
             championships.pix_instructions,
             s.name AS sport_name, p.status AS payment_status, p.amount AS payment_amount,
             p.rejection_reason AS review_notes
             FROM registrations r
             JOIN championships ON championships.id = r.championship_id
             JOIN sports s ON s.id = championships.sport_id
             LEFT JOIN registration_payments p ON p.registration_id = r.id
             WHERE r.user_id = ? ORDER BY championships.event_date DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function byOrganizer(int $organizerId, string $filter = 'all'): array
    {
        $sql = 'SELECT r.*, c.name AS championship_name, c.registration_fee, c.requires_payment,
             p.status AS payment_status, p.amount AS payment_amount, p.receipt_file AS receipt_path,
             p.updated_at AS submitted_at, p.reviewed_at, p.rejection_reason AS review_notes
             FROM registrations r
             JOIN championships c ON c.id = r.championship_id
             LEFT JOIN registration_payments p ON p.registration_id = r.id
             WHERE c.organizer_id = ?';
        $params = [$organizerId];
        $statuses = [
            'pending' => ['pendente', 'aguardando_pagamento', 'pagamento_em_analise'],
            'approved' => ['aprovado', 'confirmada'],
            'rejected' => ['rejeitado', 'pagamento_rejeitado'],
        ];
        if (isset($statuses[$filter])) {
            $placeholders = implode(', ', array_fill(0, count($statuses[$filter]), '?'));
            $sql .= ' AND r.status IN (' . $placeholders . ')';
            array_push($params, ...$statuses[$filter]);
        }
        $sql .= ' ORDER BY r.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function byChampionshipForOrganizer(int $championshipId, int $organizerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, c.name AS championship_name, c.registration_fee, c.requires_payment,
             p.status AS payment_status, p.amount AS payment_amount, p.receipt_file AS receipt_path,
             p.updated_at AS submitted_at, p.reviewed_at, p.rejection_reason AS review_notes
             FROM registrations r
             JOIN championships c ON c.id = r.championship_id
             LEFT JOIN registration_payments p ON p.registration_id = r.id
             WHERE r.championship_id = ? AND c.organizer_id = ?
             ORDER BY r.created_at DESC'
        );
        $stmt->execute([$championshipId, $organizerId]);
        return $stmt->fetchAll();
    }

    public function countPendingForChampionship(int $championshipId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM registrations
             WHERE championship_id = ?
             AND status IN ('pendente', 'aguardando_pagamento')"
        );
        $stmt->execute([$championshipId]);
        return (int) $stmt->fetchColumn();
    }

    public function countPendingForOrganizer(int $organizerId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM registrations r
             JOIN championships c ON c.id = r.championship_id
             WHERE c.organizer_id = ?
             AND r.status IN ('pendente', 'aguardando_pagamento')"
        );
        $stmt->execute([$organizerId]);
        return (int) $stmt->fetchColumn();
    }

    public function countApprovedTeamsForChampionship(int $championshipId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(DISTINCT r.team_id)
             FROM registrations r
             JOIN championships c ON c.id = r.championship_id
             WHERE r.championship_id = ?
             AND c.registration_type = 'team'
             AND r.registration_type = 'team'
             AND r.status = 'aprovado'
             AND r.team_id IS NOT NULL"
        );
        $stmt->execute([$championshipId]);
        return (int) $stmt->fetchColumn();
    }

    public function countApprovedIndividualRegistrationsForChampionship(int $championshipId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM registrations r
             JOIN championships c ON c.id = r.championship_id
             WHERE r.championship_id = ?
             AND COALESCE(c.registration_type, 'individual') <> 'team'
             AND COALESCE(r.registration_type, 'individual') <> 'team'
             AND r.status = 'aprovado'"
        );
        $stmt->execute([$championshipId]);
        return (int) $stmt->fetchColumn();
    }

    public function linkApprovedTeam(int $id, int $organizerId): void
    {
        $stmt = $this->db->prepare("SELECT r.* FROM registrations r JOIN championships c ON c.id = r.championship_id
            WHERE r.id = ? AND c.organizer_id = ? AND r.status = 'aprovado' AND c.registration_type = 'team' FOR UPDATE OF r");
        $stmt->execute([$id, $organizerId]);
        $row = $stmt->fetch();
        if (!$row || !empty($row['team_id'])) return;
        $name = trim((string) ($row['team'] ?? ''));
        if ($name === '') throw new \InvalidArgumentException('Informe o nome da equipe.');
        $teamId = (new Team())->save(['name' => $name, 'city' => $row['city'], 'responsible_name' => $row['name'], 'responsible_phone' => $row['phone'], 'status' => 'aprovado'], (int) $row['championship_id']);
        if (!$teamId) throw new \RuntimeException('Não foi possível cadastrar a equipe.');
        $link = $this->db->prepare("UPDATE registrations SET team_id = ?, registration_type = 'team' WHERE id = ?");
        $link->execute([$teamId, $id]);
    }

    public function setStatus(int $id, string $status, int $organizerId): bool
    {
        if (!in_array($status, ['pendente', 'aprovado', 'rejeitado', 'cancelado'], true)) {
            return false;
        }
        if ($status !== 'aprovado') {
            $payment = $this->db->prepare(
                "SELECT 1 FROM registration_payments WHERE registration_id = ? AND status = 'paid' LIMIT 1"
            );
            $payment->execute([$id]);
            if ($payment->fetchColumn()) {
                return false; // Pagamentos confirmados exigem fluxo financeiro separado.
            }
        }
        $stmt = $this->db->prepare(
            'UPDATE registrations
             SET status = ?
             WHERE id = ?
             AND EXISTS (
                SELECT 1 FROM championships c
                WHERE c.id = registrations.championship_id AND c.organizer_id = ?
             )'
        );
        $stmt->execute([$status, $id, $organizerId]);
        $updated = $stmt->rowCount() > 0;
        if ($updated && in_array($status, ['pendente', 'aprovado', 'rejeitado', 'cancelado'], true)) {
            $team = $this->db->prepare(
                'UPDATE teams t
                 SET status = ?, updated_at = CURRENT_TIMESTAMP
                 WHERE t.id = (
                    SELECT r.team_id
                    FROM registrations r
                    JOIN championships c ON c.id = r.championship_id
                    WHERE r.id = ?
                    AND c.organizer_id = ?
                    AND r.registration_type = ?
                    AND r.team_id IS NOT NULL
                    LIMIT 1
                 )'
            );
            $team->execute([$status, $id, $organizerId, 'team']);
        }

        if ($updated && $status === 'aprovado') $this->linkApprovedTeam($id, $organizerId);
        return $updated;
    }

    public function statsForOrganizer(int $organizerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT
             COUNT(DISTINCT c.id) AS total_championships,
             COUNT(DISTINCT CASE WHEN c.status IN (\'ativo\', \'registration_open\') THEN c.id END) AS active_events,
             COUNT(DISTINCT CASE WHEN c.status = \'encerrado\' THEN c.id END) AS closed_events,
             COUNT(r.id) AS total_registrations,
             SUM(CASE WHEN r.status IN (\'aprovado\', \'confirmada\') THEN 1 ELSE 0 END) AS confirmed,
             COALESCE(SUM(CASE WHEN p.status = \'paid\' THEN p.amount ELSE 0 END), 0) AS revenue,
             COALESCE(SUM(CASE WHEN p.status IN (\'awaiting_receipt\', \'under_review\') AND r.status NOT IN (\'rejeitado\', \'cancelado\', \'pagamento_rejeitado\') THEN p.amount ELSE 0 END), 0) AS pending_revenue
             FROM championships c
             LEFT JOIN registrations r ON r.championship_id = c.id
             LEFT JOIN registration_payments p ON p.registration_id = r.id
             WHERE c.organizer_id = ?'
        );
        $stmt->execute([$organizerId]);
        $stats = $stmt->fetch() ?: [];
        $manual = $this->db->prepare(
            'SELECT COUNT(t.id) AS manual_registrations,
             COALESCE(SUM(CASE WHEN t.manual_payment_status = \'paid\' THEN t.manual_payment_amount ELSE 0 END), 0) AS manual_revenue,
             COALESCE(SUM(CASE WHEN t.manual_payment_status = \'pending\' AND t.status NOT IN (\'rejeitado\', \'cancelado\') THEN t.manual_payment_amount ELSE 0 END), 0) AS manual_pending
             FROM teams t JOIN championships c ON c.id = t.championship_id
             WHERE c.organizer_id = ? AND NOT EXISTS (SELECT 1 FROM registrations r WHERE r.championship_id = c.id AND r.team_id = t.id)'
        );
        $manual->execute([$organizerId]);
        $manualStats = $manual->fetch() ?: [];
        $stats['manual_registrations'] = (int) ($manualStats['manual_registrations'] ?? 0);
        $stats['revenue'] = (float) ($stats['revenue'] ?? 0) + (float) ($manualStats['manual_revenue'] ?? 0);
        $stats['pending_revenue'] = (float) ($stats['pending_revenue'] ?? 0) + (float) ($manualStats['manual_pending'] ?? 0);
        return $stats;
    }

    private function championshipHasColumn(string $column): bool
    {
        return in_array($column, $this->championshipColumns(), true);
    }

    private function championshipColumns(): array
    {
        if ($this->championshipColumns !== null) {
            return $this->championshipColumns;
        }

        $this->championshipColumns = [];

        if ($this->db->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'pgsql') {
            $stmt = $this->db->prepare(
                "SELECT column_name
                 FROM information_schema.columns
                 WHERE table_name = 'championships'
                 AND table_schema = ANY (current_schemas(false))"
            );
            $stmt->execute();
            $this->championshipColumns = array_column($stmt->fetchAll(), 'column_name');
        }

        if ($this->championshipColumns === []) {
            $stmt = $this->db->prepare(
                "SELECT column_name
                 FROM information_schema.columns
                 WHERE table_name = 'championships'"
            );
            $stmt->execute();
            $this->championshipColumns = array_column($stmt->fetchAll(), 'column_name');
        }

        return $this->championshipColumns;
    }
}
