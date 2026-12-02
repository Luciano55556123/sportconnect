<?php

namespace App\Models;

class Team extends Model
{
    public function byChampionship(int $championshipId): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, COUNT(a.id) AS athletes_count,
                    CASE WHEN EXISTS (SELECT 1 FROM registrations r WHERE r.championship_id = t.championship_id AND r.team_id = t.id) THEN 1 ELSE 0 END AS has_online_registration
             FROM teams t
             LEFT JOIN athletes a ON a.team_id = t.id
             WHERE t.championship_id = ?
             GROUP BY t.id
             ORDER BY t.name'
        );
        $stmt->execute([$championshipId]);
        return $stmt->fetchAll();
    }

    public function findInChampionship(int $id, int $championshipId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM teams WHERE id = ? AND championship_id = ?');
        $stmt->execute([$id, $championshipId]);
        return $stmt->fetch() ?: null;
    }

    public function save(array $data, int $championshipId): int
    {
        $payload = $this->payload($data, $championshipId);
        $paymentStatus = $data['manual_payment_status'] ?? null;
        if ($paymentStatus !== null) {
            if (!in_array($paymentStatus, ['paid', 'pending'], true)) {
                throw new \InvalidArgumentException('Selecione uma situação de pagamento válida.');
            }
            $existing = null;
            if (!empty($data['id'])) {
                $existing = $this->findInChampionship((int) $data['id'], $championshipId);
                if (!$existing) {
                    throw new \InvalidArgumentException('Equipe não encontrada.');
                }
                $online = $this->db->prepare('SELECT 1 FROM registrations WHERE championship_id = ? AND team_id = ? LIMIT 1');
                $online->execute([$championshipId, (int) $data['id']]);
                if ($online->fetchColumn()) {
                    throw new \InvalidArgumentException('Gerencie o pagamento desta equipe nas inscrições online.');
                }
            }
            $fee = $this->db->prepare('SELECT registration_fee FROM championships WHERE id = ?');
            $fee->execute([$championshipId]);
            $payload['manual_payment_status'] = $paymentStatus;
            $payload['manual_payment_amount'] = max(0, (float) ($existing['manual_payment_amount'] ?? $fee->fetchColumn()));
        }
        $paymentUpdate = $paymentStatus !== null ? ', manual_payment_status = :manual_payment_status, manual_payment_amount = :manual_payment_amount' : '';
        $paymentColumns = $paymentStatus !== null ? ', manual_payment_status, manual_payment_amount' : '';
        $paymentValues = $paymentStatus !== null ? ', :manual_payment_status, :manual_payment_amount' : '';
        if (!empty($data['id'])) {
            $stmt = $this->db->prepare(
                'UPDATE teams
                 SET name = :name, city = :city, responsible_name = :responsible_name,
                     responsible_phone = :responsible_phone, shield = :shield,
                     status = :status' . $paymentUpdate . ', updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id AND championship_id = :championship_id
                 RETURNING id'
            );
            $stmt->execute($payload + ['id' => (int) $data['id']]);
            return (int) $stmt->fetchColumn();
        }

        $stmt = $this->db->prepare(
            'INSERT INTO teams (championship_id, name, city, responsible_name, responsible_phone, shield, status' . $paymentColumns . ')
             VALUES (:championship_id, :name, :city, :responsible_name, :responsible_phone, :shield, :status' . $paymentValues . ')
             RETURNING id'
        );
        $stmt->execute($payload);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id, int $championshipId): void
    {
        $stmt = $this->db->prepare(
            'DELETE FROM teams
             WHERE id = ? AND championship_id = ?
             AND NOT EXISTS (SELECT 1 FROM matches m WHERE m.home_team_id = teams.id OR m.away_team_id = teams.id)'
        );
        $stmt->execute([$id, $championshipId]);
    }

    private function payload(array $data, int $championshipId): array
    {
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            throw new \InvalidArgumentException('Informe o nome da equipe.');
        }

        return [
            'championship_id' => $championshipId,
            'name' => $name,
            'city' => trim($data['city'] ?? '') ?: null,
            'responsible_name' => trim($data['responsible_name'] ?? '') ?: null,
            'responsible_phone' => trim($data['responsible_phone'] ?? '') ?: null,
            'shield' => trim($data['shield'] ?? '') ?: null,
            'status' => in_array($data['status'] ?? '', ['pendente', 'aprovado', 'rejeitado', 'cancelado'], true) ? $data['status'] : 'aprovado',
        ];
    }
}
