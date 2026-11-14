<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class announcement
 * Ozname pre turnaje, zodpoveda tabulke announcements v databáze.
 */

class Announcement extends Model
{
    protected ?int $id = null;
    protected ?int $tournament_id = null;
    protected ?string $title = null;
    protected ?string $content = null;
    protected ?string $published_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTournamentId(): ?int
    {
        return $this->tournament_id;
    }

    public function setTournamentId(?int $tournamentId): void
    {
        $this->tournament_id = $tournamentId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): void
    {
        $this->content = $content;
    }

    public function getPublishedAt(): ?string
    {
        return $this->published_at;
    }
    public function setPublishedAt(?string $published_at): void
    {
        $this->published_at = $published_at;
    }

    public function getTournament(): ?Tournament
    {
        return $this->getOneRelated(Tournament::class, 'tournament_id');
    }
}