<?php
// classes/User.php
class User
{
    private ?int $id;
    private string $username;
    private string $email;
    private string $hashedPassword;

    public function __construct(string $username, string $email, string $hashedPassword, ?int $id = null)
    {

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Adresse e-mail invalide.");
        }
        $usernameClean = trim($username);
        if ($usernameClean === '') {
            throw new InvalidArgumentException("Le champ nom d'utilisateur est obligatoire et ne peut être vide.");
        }

        $this->username = $usernameClean;
        $this->email = strtolower(trim($email));
        $this->hashedPassword = $hashedPassword;
        $this->id = $id;
    }

    public static function create(string $username, string $email, string $plainPassword): self
    {
        if (strlen($plainPassword) < 12) {
            throw new InvalidArgumentException("Le mot de passe doit faire au moins 12 caractères.");
        }
        return new self($username, $email, password_hash($plainPassword, PASSWORD_DEFAULT));
    }

    public function verifyPassword(string $plain): bool
    {
        return password_verify($plain, $this->hashedPassword);
    }
    public function getUsername(): string {
        return $this->username;
    }
    public function getEmail(): string {
        return $this->email;
    }
    public function getId(): ?int {
        return $this->id;
    }
    public function getHashedPassword(): string {
        return $this->hashedPassword;
    }
}