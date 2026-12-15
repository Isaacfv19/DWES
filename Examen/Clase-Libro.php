<?php

declare(strict_types=1);

class Libro
{
    private string $titulo;
    private string $autor;
    private string $genero;
    private string $precio;
    private string $fechaPublicacion;
    private string $paginas;

    // 1. CONSTRUCTOR
    public function __construct(
        string $titulo,
        string $autor,
        string $genero,
        string $precio,
        string $fechaPublicacion,
        string $paginas,
    ) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->genero = $genero;
        $this->precio = $precio;
        $this->fechaPublicacion = $fechaPublicacion;
        $this->paginas = $paginas;
    }

    // 2. DESTRUCTOR
    public function __destruct()
    {
        echo "El objeto Persona de {$this->titulo} ({$this->autor}) ha sido destruido." . PHP_EOL;
    }

    // 3. GETTERS Y SETTERS
    public function gettitulo(): string
    {
        return $this->titulo;
    }

    public function settitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getautor(): string
    {
        return $this->autor;
    }

    public function setautor(string $autor): void
    {
        $this->autor = $autor;
    }

    public function getgenero(): string
    {
        return $this->genero;
    }

    public function setgenero(string $genero): void
    {
        $this->genero = $genero;
    }

    public function getprecio(): string
    {
        return $this->precio;
    }

    public function setprecio(string $precio): void
    {
        $this->precio = $precio;
    }

    public function getfechaPublicacion(): string
    {
        return $this->fechaPublicacion;
    }

    public function setfechaPublicacion(string $fechaPublicacion): void
    {
        $this->fechaPublicacion = $fechaPublicacion;
    }

    public function getpaginas(): string
    {
        return $this->paginas;
    }

    public function setpaginas(string $paginas): void
    {
        $this->paginas = $paginas;
    }
}

// 4. PRUEBA CON UN OBJETO
$Confesiones = new Libro(
    "Confesiones",
    "San Agustín de Hipona",
    "Autobiográfico, filosófico",
    "9,99€",
    "397",
    "465 páginas",
);
