<?php
namespace App\Exhibition\Service;

use App\Artist\{
    Model\ArtistHydrator
};
use App\Exhibition\{
    Model\ExhibitionHydrator,
    Model\ExhibitionMediaHydrator
};
use App\Media\{
    Model\MediaRole
};
use DateTimeImmutable;
use PDO;

class ExhibitionService 
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getExhibition(int $id)
    {
        $exhibitionStatement = $this->pdo->prepare(
            'select * from exhibition where id = :id'
        );
        $exhibitionStatement->execute(['id' => $id]);
        $exhibition = $exhibitionStatement->fetch();

        if (!$exhibition) return null;

        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a 
                join exhibition_artist ea on (ea.artist_id = a.id)
            where ea.exhibition_id = :id;
        ');
        $artistStatement->execute(['id' => $id]);
        $artists = $artistStatement->fetchAll();

        $mediaStatement = $this->pdo->prepare(
            'select * from exhibition_media em 
            where em.exhibition_id = :id 
            order by em."order" asc;'
        );
        $mediaStatement->execute(['id' => $id]);
        $media = $mediaStatement->fetchAll();
        
        $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
        $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

        return new ExhibitionHydrator()->hydrate([
            ...$exhibition,
            'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artists),
            'posters' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $posters),
            'gallery' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $gallery),
        ]);
    }

    public function fetchExhibitions()
    {
        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a 
                join exhibition_artist ea on (ea.artist_id = a.id)
            where ea.exhibition_id = :id;
        ');
        
        $mediaStatement = $this->pdo->prepare(
            'select * from exhibition_media em 
            where em.exhibition_id = :id 
            order by em."order" asc;'
        );

        $exhibitionStatement = $this->pdo->prepare(
            'select * from exhibition'
        );
        $exhibitionStatement->execute();
        $exhibitions = $exhibitionStatement->fetchAll();
        
        return array_map(function ($exhibition) use ($artistStatement, $mediaStatement) {

            $artistStatement->execute(['id' => $exhibition['id']]);
            $artists = $artistStatement->fetchAll();

            $mediaStatement->execute(['id' => $exhibition['id']]);
            $media = $mediaStatement->fetchAll();

            $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
            $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

            return new ExhibitionHydrator()->hydrate([
                ...$exhibition,
                'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artists),
                'posters' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $posters),
                'gallery' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $gallery),
            ]);
        }, $exhibitions);
        
    }

    public function fetchExhibitionsByYear(DateTimeImmutable $date)
    {
        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a 
                join exhibition_artist ea on (ea.artist_id = a.id)
            where ea.exhibition_id = :id;
        ');
        
        $mediaStatement = $this->pdo->prepare(
            'select * from exhibition_media em 
            where em.exhibition_id = :id 
            order by em."order" asc;'
        );

        $exhibitionStatement = $this->pdo->prepare(
            'select * from exhibition e
            where extract(year from e.start_date) = :year
            order by e.start_date desc'
        );
        $exhibitionStatement->execute(['year' => $date->format('Y')]);
        $exhibitions = $exhibitionStatement->fetchAll();
        
        return array_map(function ($exhibition) use ($artistStatement, $mediaStatement) {

            $artistStatement->execute(['id' => $exhibition['id']]);
            $artists = $artistStatement->fetchAll();

            $mediaStatement->execute(['id' => $exhibition['id']]);
            $media = $mediaStatement->fetchAll();

            $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
            $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

            return new ExhibitionHydrator()->hydrate([
                ...$exhibition,
                'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artists),
                'posters' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $posters),
                'gallery' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $gallery),
            ]);
        }, $exhibitions);
        
    }

    public function fetchExhibitionsByArtist(int $id)
    {
        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a 
                join exhibition_artist ea on (ea.artist_id = a.id)
            where ea.exhibition_id = :id;
        ');
        
        $mediaStatement = $this->pdo->prepare(
            'select * from exhibition_media em 
            where em.exhibition_id = :id 
            order by em."order" asc;'
        );

        $statement = $this->pdo->prepare(
            'select e.* from exhibition_artist ea
                join exhibition e on (ea.exhibition_id = e.id)
            where ea.artist_id = :id;'
        );
        $statement->execute(['id' => $id]);

        return array_map(function ($exhibition) use ($artistStatement, $mediaStatement)  {

            $artistStatement->execute(['id' => $exhibition['id']]);
            $artists = $artistStatement->fetchAll();

            $mediaStatement->execute(['id' => $exhibition['id']]);
            $media = $mediaStatement->fetchAll();

            $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
            $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

            return new ExhibitionHydrator()->hydrate([
                ...$exhibition,
                'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artists),
                'posters' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $posters),
                'gallery' => array_map(fn ($media) => new ExhibitionMediaHydrator()->hydrate($media), $gallery),
            ]);
        }, $statement->fetchAll());
    }

    public function fetchExhibitionsYears()
    {
        $statement = $this->pdo->prepare(
            'select EXTRACT(year from e.start_date) as year from exhibition e
            group by year
            order by year desc;'
        );
        $statement->execute();

        return array_map(fn ($year) => $year['year'], $statement->fetchAll());

    }
}