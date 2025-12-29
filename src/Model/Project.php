<?php

namespace App\Model;

class Project
{
    private string $id;
    private string $title;
    private string $shortDescription;
    private string $image;
    private ?string $externalLink;
    private ?string $githubLink;
    private ?string $downloadLink;
    private array $technologies;
    private array $carouselImages;
    private string $fullDescription;
    private string $category;

    public function __construct(
        string $id,
        string $title,
        string $shortDescription,
        string $image,
        ?string $externalLink = null,
        ?string $githubLink = null,
        ?string $downloadLink = null,
        array $technologies = [],
        array $carouselImages = [],
        string $fullDescription = '',
        string $category = 'web'
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->shortDescription = $shortDescription;
        $this->image = $image;
        $this->externalLink = $externalLink;
        $this->githubLink = $githubLink;
        $this->downloadLink = $downloadLink;
        $this->technologies = $technologies;
        $this->carouselImages = $carouselImages;
        $this->fullDescription = $fullDescription;
        $this->category = $category;
    }

    // Getters
    public function getId(): string 
    { 
        return $this->id; 
    }
    
    public function getTitle(): string 
    { 
        return $this->title; 
    }
    
    public function getShortDescription(): string 
    { 
        return $this->shortDescription; 
    }
    
    public function getImage(): string 
    { 
        return $this->image; 
    }
    
    public function getExternalLink(): ?string 
    { 
        return $this->externalLink; 
    }
    
    public function getGithubLink(): ?string 
    { 
        return $this->githubLink; 
    }
    
    public function getDownloadLink(): ?string 
    { 
        return $this->downloadLink; 
    }
    
    public function getTechnologies(): array 
    { 
        return $this->technologies; 
    }
    
    public function getCarouselImages(): array 
    { 
        return $this->carouselImages; 
    }
    
    public function getFullDescription(): string 
    { 
        return $this->fullDescription; 
    }
    
    public function getCategory(): string 
    { 
        return $this->category; 
    }

    /**
     * Alias pour la compatibilité avec Angular (images au lieu de carouselImages)
     */
    public function getImages(): array 
    { 
        return $this->carouselImages; 
    }
}