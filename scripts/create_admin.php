<?php
declare(strict_types=1);
$config=require dirname(__DIR__).'/config/config.php';
$dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',$config['database']['host'],$config['database']['port'],$config['database']['name'],$config['database']['charset']);
$pdo=new PDO($dsn,$config['database']['user'],$config['database']['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Csak parancssorból futtatható.\n"); }
function ask(string $label): string { echo $label; return trim((string)fgets(STDIN)); }
$name=ask("Admin neve: ");
$email=ask("Admin e-mail címe: ");
echo "Jelszó: ";
$password=trim((string)fgets(STDIN));
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<10) {
    fwrite(STDERR,"Hibás adat. A jelszó legalább 10 karakter legyen.\n"); exit(1);
}
$stmt=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
$stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
echo "Adminisztrátor sikeresen létrehozva.\n";
