# Pechverhelping

Een online pechverhelpingsdienst in PHP en MySQL (eindproject Backend development, Thomas More).
Een klant registreert voertuigen en roept hulp in bij panne, een dépanneur kiest de oproep en sluit ze af,
en de admin ziet klanten, dépanneurs en winst.

## Team

| voornaam | Github |
|---|---|
| Zaynaba | zaynaba10 |
| Denzel | denzel7292 |
| Jesse | vangindertaeljesse-svg |
| Vanesssa | Isaness |




## Installatie

1. Clone de repo in je `htdocs`-map van MAMP of XAMPP.
2. Maak de databank aan: plak `database/schema.sql` in phpMyAdmin (tab SQL) of DBeaver.
3. Kopieer `config/config.example.ini` naar `config/config.ini` en vul je eigen gegevens in.
4. Surf naar `http://localhost:8888/pechverhelping` (MAMP) of `http://localhost/pechverhelping` (XAMPP).

## Mappen

```
classes/    PHP-classes (User, Vehicle, Membership, Call, Payment, Db, ...)
ajax/       PHP-bestanden die JSON teruggeven voor de AJAX-features
js/         JavaScript (fetch)
css/        opmaak
config/     config.example.ini (config.ini staat in .gitignore)
database/   schema.sql
```

## taakverdeling

| Zaynaba | Accounts, voertuigen en lidmaatschap |
| Student 2 | Oproep plaatsen (klant) |
| Student 3 | Dépanneur |
| Student 4 | Admin en basis (Db-singleton, config, Railway) |

## Git-afspraken

- Conventional commits: `feat:`, `fix:`, `style:`, `refactor:`, `docs:`, `chore:`
- Werk op een eigen branch per feature (`feature/voertuigen`) en voeg samen via een pull request
  die een teamlid nakijkt.
- Commit klein en vaak, push minstens elke werkdag.
- Nooit wachtwoorden committen.
