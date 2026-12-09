<?php
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires : ajout d'un sport, modification d'un pays, suppression d'un lieu,
 * contrôle des doublons, hachage Bcrypt et échappement XSS.
 * Base SQLite en mémoire : aucune base MySQL n'est modifiée.
 */
final class Jo2028Test extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $this->pdo->exec('CREATE TABLE sport (id_sport INTEGER PRIMARY KEY AUTOINCREMENT, nom_sport TEXT NOT NULL UNIQUE)');
        $this->pdo->exec('CREATE TABLE pays  (id_pays  INTEGER PRIMARY KEY AUTOINCREMENT, nom_pays  TEXT NOT NULL UNIQUE)');
        $this->pdo->exec('CREATE TABLE lieu  (id_lieu  INTEGER PRIMARY KEY AUTOINCREMENT, nom_lieu TEXT NOT NULL UNIQUE, ville_lieu TEXT NOT NULL)');
    }

    public function testAjoutSport(): void
    {
        $id = repo_insert($this->pdo, 'sport', ['nom_sport' => 'Judo']);
        $row = repo_find($this->pdo, 'sport', ['id_sport' => $id]);
        $this->assertSame('Judo', $row['nom_sport']);
    }

    public function testDoublonSportDetecte(): void
    {
        repo_insert($this->pdo, 'sport', ['nom_sport' => 'Judo']);
        $this->assertTrue(repo_duplicate($this->pdo, 'sport', ['nom_sport' => 'Judo']));
        $this->assertFalse(repo_duplicate($this->pdo, 'sport', ['nom_sport' => 'Natation']));
    }

    public function testModificationPaysEtExclusionDeLaLigneCourante(): void
    {
        $id = repo_insert($this->pdo, 'pays', ['nom_pays' => 'Frnace']);
        repo_update($this->pdo, 'pays', ['nom_pays' => 'France'], ['id_pays' => $id]);
        $this->assertSame('France', repo_find($this->pdo, 'pays', ['id_pays' => $id])['nom_pays']);
        // renommer en son propre nom n'est pas un doublon
        $this->assertFalse(repo_duplicate($this->pdo, 'pays', ['nom_pays' => 'France'], ['id_pays' => $id]));
    }

    public function testSuppressionLieu(): void
    {
        $id = repo_insert($this->pdo, 'lieu', ['nom_lieu' => 'SoFi Stadium', 'ville_lieu' => 'Inglewood']);
        $this->assertSame(1, repo_delete($this->pdo, 'lieu', ['id_lieu' => $id]));
        $this->assertNull(repo_find($this->pdo, 'lieu', ['id_lieu' => $id]));
    }

    public function testInjectionSqlTraiteeCommeSimpleTexte(): void
    {
        $payload = "x'); DROP TABLE sport; --";
        repo_insert($this->pdo, 'sport', ['nom_sport' => $payload]);
        $this->assertTrue(repo_duplicate($this->pdo, 'sport', ['nom_sport' => $payload]));
        $this->assertSame(1, (int) $this->pdo->query('SELECT COUNT(*) FROM sport')->fetchColumn()); // la table existe toujours
    }

    public function testHachageBcrypt(): void
    {
        $hash = password_hash('Admin2028!', PASSWORD_BCRYPT);
        $this->assertStringStartsWith('$2y$', $hash);
        $this->assertNotSame('Admin2028!', $hash);
        $this->assertTrue(password_verify('Admin2028!', $hash));
        $this->assertFalse(password_verify('mauvais', $hash));
    }

    public function testEchappementXss(): void
    {
        $this->assertSame('&lt;script&gt;alert(&#039;x&#039;)&lt;/script&gt;', e("<script>alert('x')</script>"));
    }

    public function testValidationDateHeure(): void
    {
        $this->assertTrue(valid_date('2028-07-15'));
        $this->assertFalse(valid_date('2028-02-31'));
        $this->assertTrue(valid_time('18:30'));
        $this->assertFalse(valid_time('25:00'));
    }
}
