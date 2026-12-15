<?php
namespace App\Artist\Service;

use App\Artist\Model\ArtistHydrator;
use PDO;

class ArtistService 
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getArtist(int $id)
    {
        $statement = $this->pdo->prepare('select * from artist where id = :id');
        $statement->execute(['id' => $id]);
        $artist = $statement->fetch();

        return $artist
            ? new ArtistHydrator()->hydrate($artist)
            : null; 
    }

    public function fetchArtists()
    {
        $statement = $this->pdo->prepare('select * from artist;');
        $statement->execute();

        return array_map(
            fn ($artist) => new ArtistHydrator()->hydrate($artist), 
            $statement->fetchAll()
        );   
    }
}