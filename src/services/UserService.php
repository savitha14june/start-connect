<?php
// Verarbeitet Anmeldung und Änderungen am Benutzerprofil.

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

    // Prüft die Anmeldedaten des Kontos.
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
    // Prüft und verarbeitet Änderungen der persönlichen Daten.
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

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Bitte geben Sie Ihren Namen ein.';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'Bitte geben Sie höchstens 150 Zeichen ein.';
        }
        if ($role === 'founder' && $address === '') {
            $errors['address'] = 'Bitte geben Sie Ihre Geschäftsadresse ein.';
        } elseif (mb_strlen($address) > 255) {
            $errors['address'] = 'Bitte geben Sie höchstens 255 Zeichen ein.';
        }
        if ($telephone !== '' && (!preg_match('/^[0-9+\-\s()\/]{5,50}$/D', $telephone)
            || strlen(preg_replace('/\D/', '', $telephone)) < 5)) {
            $errors['telephone'] = 'Bitte geben Sie eine gültige Telefonnummer ein, zum Beispiel +49 511 123456.';
        }
        if (mb_strlen($profileBio) > 1500) {
            $errors['profile_bio'] = 'Bitte kürzen Sie das Profil auf höchstens 1.500 Zeichen.';
        }

        if ($role === 'founder') {
            $cardLast4 = '';
            $cardExpiry = '';
        } else {
            if ($cardLast4 !== '' && !preg_match('/^[0-9]{4}$/D', $cardLast4)) {
                $errors['card_last4'] = 'Bitte geben Sie genau die letzten vier Ziffern ein.';
            }
            if ($cardExpiry !== '' && !preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2}|[0-9]{4})$/D', $cardExpiry)) {
                $errors['card_expiry'] = 'Bitte geben Sie das Ablaufdatum als MM/JJ oder MM/JJJJ ein, zum Beispiel 12/28.';
            }
        }

        if ($errors) {
            return ['ok' => false, 'error' => 'Bitte prüfen Sie die markierten Felder.', 'errors' => $errors];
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