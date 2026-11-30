<?php

declare(strict_types=1);

class UserService
{
    private UserRepo $userRepo;
    private \App\Logger $logger;

    public function __construct(UserRepo $userRepo, \App\Logger $logger)
    {
        $this->userRepo = $userRepo;
        $this->logger = $logger;
    }

    public function login(string $email, string $password): ?array
    {
        $user = $this->userRepo->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->logger->warning('Login fehlgeschlagen', [
                'email' => $email,
            ]);

            return null;
        }

        $this->logger->info('Login erfolgreich', [
            'user_id' => $user['id'],
            'email'   => $user['email'],
        ]);

        return $user;
    }

    public function getUserProfile(int $userId): ?array
    {
        return $this->userRepo->findById($userId);
    }

    /**
     * @return array{ok: bool, error?: string}
     */
    public function updatePersonalDetails(int $userId, array $input): array
    {
        $user = $this->userRepo->findById($userId);

        if (!$user) {
            $this->logger->warning('Profil-Aktualisierung fehlgeschlagen: Benutzer nicht gefunden', [
                'user_id' => $userId,
            ]);

            return ['ok' => false, 'error' => 'Benutzerkonto wurde nicht gefunden.'];
        }

        $role = (string) ($user['role'] ?? 'investor');
        $name = trim((string) ($input['name'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $telephone = trim((string) ($input['telephone'] ?? ''));
        $profileBio = trim((string) ($input['profile_bio'] ?? ''));
        $cardLast4 = trim((string) ($input['card_last4'] ?? ''));
        $cardExpiry = trim((string) ($input['card_expiry'] ?? ''));

        if ($name === '') {
            $this->logger->warning('Profil-Aktualisierung fehlgeschlagen: Name fehlt', [
                'user_id' => $userId,
                'role'    => $role,
            ]);

            $label = $role === 'founder' ? 'Name / Ansprechpartner' : 'Vollständiger Name';
            return ['ok' => false, 'error' => "Bitte geben Sie das Feld „{$label}“ an."];
        }

        if ($telephone !== '' && !preg_match('/^[0-9+\-\s()\/]{5,50}$/', $telephone)) {
            $this->logger->warning('Profil-Aktualisierung fehlgeschlagen: Ungültige Telefonnummer', [
                'user_id' => $userId,
                'role'    => $role,
            ]);

            return ['ok' => false, 'error' => 'Bitte geben Sie eine gültige Telefonnummer ein.'];
        }

        if ($role === 'founder') {
            if ($address === '') {
                $this->logger->warning('Profil-Aktualisierung fehlgeschlagen: Geschäftsadresse fehlt (Founder)', [
                    'user_id' => $userId,
                ]);

                return ['ok' => false, 'error' => 'Als Gründer/Unternehmen ist eine Geschäftsadresse erforderlich.'];
            }

            $cardLast4 = '';
            $cardExpiry = '';
        } else {
            if ($cardLast4 !== '' && !preg_match('/^\d{4}$/', $cardLast4)) {
                $this->logger->warning('Profil-Aktualisierung fehlgeschlagen: Ungültige Kartenendziffern', [
                    'user_id' => $userId,
                    'role'    => $role,
                ]);

                return ['ok' => false, 'error' => 'Die letzten 4 Kartenziffern müssen aus genau 4 Ziffern bestehen.'];
            }

            if ($cardExpiry !== '' && !preg_match('/^(0[1-9]|1[0-2])\/(\d{2}|\d{4})$/', $cardExpiry)) {
                $this->logger->warning('Profil-Aktualisierung fehlgeschlagen: Ungültiges Kartengültigkeitsdatum', [
                    'user_id' => $userId,
                    'role'    => $role,
                ]);

                return ['ok' => false, 'error' => 'Bitte geben Sie das Ablaufdatum im Format MM/JJ oder MM/JJJJ ein.'];
            }
        }

        $updated = $this->userRepo->updatePersonalDetails($userId, [
            'name'        => $name,
            'address'     => $address,
            'telephone'   => $telephone,
            'profile_bio' => $profileBio,
            'card_last4'  => $cardLast4,
            'card_expiry' => $cardExpiry,
        ]);

        if (!$updated) {
            $this->logger->warning('Profil-Aktualisierung in DB fehlgeschlagen', [
                'user_id' => $userId,
                'role'    => $role,
            ]);

            return ['ok' => false, 'error' => 'Die Änderungen konnten nicht gespeichert werden.'];
        }

        $this->logger->info('Persönliche Daten aktualisiert', [
            'user_id' => $userId,
            'role'    => $role,
        ]);

        return ['ok' => true];
    }
}