<?php

require_once(__DIR__ . "/Tipo.php");
require_once(__DIR__ . "/Filme.php");

class Personagem {
    
    private ?int $id = null;
    private ?string $url = null;
    private ?string $nome = null;
    private ?string $poder = null;
    private ?Tipo $tipo = null;
    private ?Filme $filme = null;
    private ?Personagem $arquiInimigo = null;
    
    /**
     * Get the value of id
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of url
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Set the value of url
     */
    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get the value of nome
     */
    public function getNome(): ?string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(?string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of poder
     */
    public function getPoder(): ?string
    {
        return $this->poder;
    }

    /**
     * Set the value of poder
     */
    public function setPoder(?string $poder): self
    {
        $this->poder = $poder;

        return $this;
    }

    /**
     * Get the value of tipo
     */
    public function getTipo(): ?Tipo
    {
        return $this->tipo;
    }

    /**
     * Set the value of tipo
     */
    public function setTipo(?Tipo $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get the value of filme
     */
    public function getFilme(): ?Filme
    {
        return $this->filme;
    }

    /**
     * Set the value of filme
     */
    public function setFilme(?Filme $filme): self
    {
        $this->filme = $filme;

        return $this;
    }

    /**
     * Get the value of arquiInimigo
     */
    public function getArquiInimigo(): ?Personagem
    {
        return $this->arquiInimigo;
    }

    /**
     * Set the value of arquiInimigo
     */
    public function setArquiInimigo(?Personagem $arquiInimigo): self
    {
        $this->arquiInimigo = $arquiInimigo;

        return $this;
    }
}

?>