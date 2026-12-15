<?php
header("Content-Type: text/plain");

class Buku
{
    public static int $jumlahDibuat = 0;

    private string $judul;
    private bool $sedangDipinjam = false;

    public function __construct(string $judul)
    {
        $this->judul = $judul;
        self::$jumlahDibuat++;
    }

    public static function judulValid(string $judul): bool
    {
        return trim($judul) !== "";
    }

    public static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }

    public function pinjam(): void
    {
        $this->sedangDipinjam = true;
    }

    public function getStatus(): string
    {
        return $this->sedangDipinjam ? "Dipinjam" : "Tersedia";
    }

    public function getJudul(): string
    {
        return $this->judul;
    }
}


echo "1. Validasi judul benar: ";
var_dump(Buku::judulValid("OOP PHP"));


echo "2. Validasi judul kosong: ";
var_dump(Buku::judulValid("   "));


$buku1 = new Buku("OOP PHP");
$buku2 = new Buku("Basis Data");
echo "3. Jumlah objek: " . Buku::getJumlahDibuat() . PHP_EOL;


echo "4. Akses static property: " . Buku::$jumlahDibuat . PHP_EOL;


$buku1->pinjam();
echo "5. State instance:" . PHP_EOL;
echo "   " . $buku1->getJudul() . " = " . $buku1->getStatus() . PHP_EOL;
echo "   " . $buku2->getJudul() . " = " . $buku2->getStatus() . PHP_EOL;