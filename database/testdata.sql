-- Testaccounts (alleen voor lokaal testen!). Wachtwoord van allemaal: test1234
-- Admins en dépanneurs registreren niet zelf, daarom staan ze hier.
USE pechverhelping;

INSERT INTO gebruikers (rol, voornaam, achternaam, email, telefoon, wachtwoord) VALUES
    ('admin',     'Joris', 'Admin',     'admin@pech.be',      NULL,         '$2y$10$aBmtTJJ8Uf7T/ei1LNjt1OWm7/FfUscftAqTgFJ9nE3ZPguKRUpWq'),
    ('depanneur', 'Dirk',  'Depanneur', 'depanneur1@pech.be', '0470000001', '$2y$10$aBmtTJJ8Uf7T/ei1LNjt1OWm7/FfUscftAqTgFJ9nE3ZPguKRUpWq'),
    ('depanneur', 'Sofie', 'Depanneur', 'depanneur2@pech.be', '0470000002', '$2y$10$aBmtTJJ8Uf7T/ei1LNjt1OWm7/FfUscftAqTgFJ9nE3ZPguKRUpWq'),
    ('klant',     'Klaas', 'Klant',     'klant1@pech.be',     '0470000003', '$2y$10$aBmtTJJ8Uf7T/ei1LNjt1OWm7/FfUscftAqTgFJ9nE3ZPguKRUpWq');
