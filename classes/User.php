<?php
declare(strict_types=1);

class User
{
    private string $voornaam = '';
    private string $achternaam = '';
    private string $email = '';
    private ?string $telefoon = null;
    private string $wachtwoord = '';
    private bool $opgeslagen = false;

    public function getVoornaam(): string
    {
        return $this->voornaam;
    }

    public function setVoornaam(string $voornaam): self
    {
        $voornaam = trim($voornaam);

        if ($voornaam === '' || self::characterLength($voornaam) > 50) {
            throw new InvalidArgumentException('Vul een voornaam in van maximaal 50 tekens.');
        }

        $this->voornaam = $voornaam;
        return $this;
    }

    public function getAchternaam(): string
    {
        return $this->achternaam;
    }

    public function setAchternaam(string $achternaam): self
    {
        $achternaam = trim($achternaam);

        if ($achternaam === '' || self::characterLength($achternaam) > 50) {
            throw new InvalidArgumentException('Vul een achternaam in van maximaal 50 tekens.');
        }

        $this->achternaam = $achternaam;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $email = trim($email);

        if (self::characterLength($email) > 100 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Dit is geen geldig e-mailadres.');
        }

        $this->email = strtolower($email);
        return $this;
    }

    public function getTelefoon(): ?string
    {
        return $this->telefoon;
    }

    public function setTelefoon(string $telefoon): self
    {
        $telefoon = trim($telefoon);

        if (self::characterLength($telefoon) > 20) {
            throw new InvalidArgumentException('Een telefoonnummer mag maximaal 20 tekens bevatten.');
        }

        $this->telefoon = $telefoon === '' ? null : $telefoon;
        return $this;
    }

    public function setWachtwoord(string $wachtwoord): self
    {
        if (self::characterLength($wachtwoord) < 8) {
            throw new InvalidArgumentException('Je wachtwoord moet minstens 8 tekens bevatten.');
        }

        $this->wachtwoord = $wachtwoord;
        return $this;
    }

    public static function emailExists(string $email): bool
    {
        $connection = Db::getInstance()->getConnection();
        $statement = $connection->prepare(
            'SELECT 1 FROM gebruikers WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => strtolower(trim($email))]);

        return $statement->fetchColumn() !== false;
    }

    public function save(): void
    {
        if ($this->opgeslagen) {
            throw new LogicException('Deze gebruiker is al opgeslagen.');
        }

        if ($this->voornaam === '' || $this->achternaam === '' || $this->email === '' || $this->wachtwoord === '') {
            throw new InvalidArgumentException('Vul alle verplichte gegevens in.');
        }

        $hash = password_hash($this->wachtwoord, PASSWORD_DEFAULT);
        if ($hash === false) {
            throw new RuntimeException('Het wachtwoord kon niet veilig worden verwerkt.');
        }

        $connection = Db::getInstance()->getConnection();
        $statement = $connection->prepare(
            'INSERT INTO gebruikers (rol, voornaam, achternaam, email, telefoon, wachtwoord)
             VALUES (:rol, :voornaam, :achternaam, :email, :telefoon, :wachtwoord)'
        );
        $statement->execute([
            'rol' => 'klant',
            'voornaam' => $this->voornaam,
            'achternaam' => $this->achternaam,
            'email' => $this->email,
            'telefoon' => $this->telefoon,
            'wachtwoord' => $hash,
        ]);

        $this->wachtwoord = $hash;
        $this->opgeslagen = true;
    }

    private static function characterLength(string $value): int
    {
        $length = preg_match_all('/./us', $value, $matches);
        if ($length === false) {
            throw new InvalidArgumentException('Gebruik geldige tekst voor dit veld.');
        }

        return $length;
    }
}
