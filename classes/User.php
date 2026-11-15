<?php
require_once __DIR__ . '/Db.php';

class User
{
    private ?int $id = null;
    private string $rol = 'klant';
    private string $voornaam;
    private string $achternaam;
    private string $email;
    private ?string $telefoon = null;
    private string $wachtwoord; // altijd de HASH, nooit het gewone wachtwoord

    // ---------- getters ----------

    public function getId(): ?int { return $this->id; }
    public function getRol(): string { return $this->rol; }
    public function getVoornaam(): string { return $this->voornaam; }
    public function getAchternaam(): string { return $this->achternaam; }
    public function getEmail(): string { return $this->email; }
    public function getTelefoon(): ?string { return $this->telefoon; }

    // ---------- setters (met controle) ----------

    public function setRol(string $rol): self
    {
        if (!in_array($rol, ['klant', 'depanneur', 'admin'])) {
            throw new Exception('Ongeldige rol.');
        }
        $this->rol = $rol;
        return $this;
    }

    public function setVoornaam(string $voornaam): self
    {
        $voornaam = trim($voornaam);
        if ($voornaam === '') {
            throw new Exception('Voornaam mag niet leeg zijn.');
        }
        $this->voornaam = $voornaam;
        return $this;
    }

    public function setAchternaam(string $achternaam): self
    {
        $achternaam = trim($achternaam);
        if ($achternaam === '') {
            throw new Exception('Achternaam mag niet leeg zijn.');
        }
        $this->achternaam = $achternaam;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Dit is geen geldig e-mailadres.');
        }
        $this->email = $email;
        return $this;
    }

    public function setTelefoon(?string $telefoon): self
    {
        $telefoon = trim((string) $telefoon);
        $this->telefoon = $telefoon === '' ? null : $telefoon;
        return $this;
    }

    // Krijgt het gewone wachtwoord en bewaart meteen de hash.
    public function setWachtwoord(string $wachtwoord): self
    {
        if (strlen($wachtwoord) < 8) {
            throw new Exception('Je wachtwoord moet minstens 8 tekens lang zijn.');
        }
        $this->wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);
        return $this;
    }

    // ---------- databank ----------

    // Nieuwe gebruiker opslaan (INSERT).
    public function save(): bool
    {
        if (self::emailExists($this->email)) {
            throw new Exception('Er bestaat al een account met dit e-mailadres.');
        }

        $conn = Db::getConnection();
        $statement = $conn->prepare(
            'INSERT INTO gebruikers (rol, voornaam, achternaam, email, telefoon, wachtwoord)
             VALUES (:rol, :voornaam, :achternaam, :email, :telefoon, :wachtwoord)'
        );
        $statement->bindValue(':rol', $this->rol);
        $statement->bindValue(':voornaam', $this->voornaam);
        $statement->bindValue(':achternaam', $this->achternaam);
        $statement->bindValue(':email', $this->email);
        $statement->bindValue(':telefoon', $this->telefoon);
        $statement->bindValue(':wachtwoord', $this->wachtwoord);
        $result = $statement->execute();

        $this->id = (int) $conn->lastInsertId();
        return $result;
    }

    public static function emailExists(string $email): bool
    {
        $statement = Db::getConnection()->prepare('SELECT id FROM gebruikers WHERE email = :email');
        $statement->bindValue(':email', strtolower(trim($email)));
        $statement->execute();
        return $statement->fetch() !== false;
    }

    // Geeft een User-object terug als e-mail en wachtwoord kloppen, anders null.
    public static function login(string $email, string $wachtwoord): ?User
    {
        $statement = Db::getConnection()->prepare('SELECT * FROM gebruikers WHERE email = :email AND actief = 1');
        $statement->bindValue(':email', strtolower(trim($email)));
        $statement->execute();
        $rij = $statement->fetch();

        if ($rij === false || !password_verify($wachtwoord, $rij['wachtwoord'])) {
            return null;
        }
        return self::fromRow($rij);
    }

    public static function findById(int $id): ?User
    {
        $statement = Db::getConnection()->prepare('SELECT * FROM gebruikers WHERE id = :id');
        $statement->bindValue(':id', $id);
        $statement->execute();
        $rij = $statement->fetch();
        return $rij === false ? null : self::fromRow($rij);
    }

    // Maakt een User-object van een rij uit de databank.
    private static function fromRow(array $rij): User
    {
        $user = new User();
        $user->id = (int) $rij['id'];
        $user->rol = $rij['rol'];
        $user->voornaam = $rij['voornaam'];
        $user->achternaam = $rij['achternaam'];
        $user->email = $rij['email'];
        $user->telefoon = $rij['telefoon'];
        $user->wachtwoord = $rij['wachtwoord'];
        return $user;
    }
}
