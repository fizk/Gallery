<?php
namespace App\Shop\Service;

use App\Artist\{
    Model\ArtistHydrator
};
use App\Media\{
    Model\MediaRole
};
use App\Shop\{
    Model\ShopHydrator,
    Model\ShopMediaHydrator
};
use PDO;

class ShopService 
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getShop(int $id)
    {
        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a
                join shop_artist sa on (sa.artist_id = a.id)
            where sa.shop_id = :id;'
        );
        $mediaStatement = $this->pdo->prepare(
            'select * from shop_media sm 
            where sm.shop_id = :id 
            order by "order" asc;'
        );

        $shopStatement = $this->pdo->prepare(
            'select * from shop where active = true and id = :id'
        );
        $shopStatement->execute(['id' => $id]);
        $shop = $shopStatement->fetch();

        if (!$shop) return null;
        
        $artistStatement->execute(['id' => $shop['id']]);
        $mediaStatement->execute(['id' => $shop['id']]);
        $media = $mediaStatement->fetchAll();

        $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
        $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

        return new ShopHydrator()->hydrate([
            ...$shop,
            'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artistStatement->fetchAll( )),
            'posters' => array_map(fn ($media) => new ShopMediaHydrator()->hydrate($media), $posters),
            'gallery' => array_map(fn ($media) => new ShopMediaHydrator()->hydrate($media), $gallery),
        ]);
        
    }

    public function fetchShop()
    {
        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a
                join shop_artist sa on (sa.artist_id = a.id)
            where sa.shop_id = :id;'
        );
        $mediaStatement = $this->pdo->prepare(
            'select * from shop_media sm 
            where sm.shop_id = :id 
            order by "order" asc;'
        );

        $shopStatement = $this->pdo->prepare(
            'select * from shop where active = true'
        );
        $shopStatement->execute();

        return array_map(function ($shop) use ($artistStatement, $mediaStatement){
            $artistStatement->execute(['id' => $shop['id']]);
            $mediaStatement->execute(['id' => $shop['id']]);
            $media = $mediaStatement->fetchAll();

            $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
            $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

            return new ShopHydrator()->hydrate([
                ...$shop,
                'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artistStatement->fetchAll( )),
                'posters' => array_map(fn ($media) => new ShopMediaHydrator()->hydrate($media), $posters),
                'gallery' => array_map(fn ($media) => new ShopMediaHydrator()->hydrate($media), $gallery),
            ]);
        }, $shopStatement->fetchAll());
    }

    public function fetchShopByArtist(int $id)
    {
        $artistStatement = $this->pdo->prepare(
            'select a.* from artist a
                join shop_artist sa on (sa.artist_id = a.id)
            where sa.shop_id = :id;'
        );
        $mediaStatement = $this->pdo->prepare(
            'select * from shop_media sm 
            where sm.shop_id = :id 
            order by "order" asc;'
        );

        $shopStatement = $this->pdo->prepare(
            'select s.* from shop_artist sa
                join shop s on (sa.shop_id  = s.id)
            where sa.artist_id = :id and s.active = true;'
        );
        $shopStatement->execute(['id' => $id]);

        return array_map(function ($shop) use ($artistStatement, $mediaStatement){
            $artistStatement->execute(['id' => $shop['id']]);
            $mediaStatement->execute(['id' => $shop['id']]);
            $media = $mediaStatement->fetchAll();

            $posters = array_filter($media, fn ($media) => $media['role'] === MediaRole::Poster->value);
            $gallery = array_filter($media, fn ($media) => $media['role'] !== MediaRole::Poster->value);

            return new ShopHydrator()->hydrate([
                ...$shop,
                'artists' => array_map(fn ($artist) => new ArtistHydrator()->hydrate($artist), $artistStatement->fetchAll( )),
                'posters' => array_map(fn ($media) => new ShopMediaHydrator()->hydrate($media), $posters),
                'gallery' => array_map(fn ($media) => new ShopMediaHydrator()->hydrate($media), $gallery),
            ]);
        }, $shopStatement->fetchAll());
    }
}