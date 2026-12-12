<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductorRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductorService
{
    protected $repository;

    public function __construct(ProductorRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarProductores(array $filters, int $limitPerPage)
    {
        return $this->repository->getAll($filters, $limitPerPage);
    }

    public function obtenerProductor(int $id)
    {
        return $this->repository->getById($id);
    }

    public function crearProductor(array $data)
    {
        // Manejo de la subida de imagen (Logo) con optimización
        if (isset($data['Logo_URL']) && $data['Logo_URL'] instanceof UploadedFile) {
            $data['Logo_URL'] = $this->procesarImagen($data['Logo_URL'], 'logos');
        }

        if (isset($data['Imagenes_Instalaciones']) && is_array($data['Imagenes_Instalaciones'])) {
            $data['Imagenes_Instalaciones'] = $this->procesarImagenesInstalaciones($data['Imagenes_Instalaciones']);
        }

        return $this->repository->create($data);
    }

    public function actualizarProductor(int $id, array $data)
    {
        if (isset($data['Logo_URL']) && $data['Logo_URL'] instanceof UploadedFile) {
            $data['Logo_URL'] = $this->procesarImagen($data['Logo_URL'], 'logos');
        }

        if (isset($data['Imagenes_Instalaciones']) && is_array($data['Imagenes_Instalaciones'])) {
            $data['Imagenes_Instalaciones'] = $this->procesarImagenesInstalaciones($data['Imagenes_Instalaciones']);
        }

        return $this->repository->update($id, $data);
    }

    public function eliminarProductor(int $id)
    {
        return $this->repository->delete($id);
    }

    private function procesarImagenesInstalaciones(array $imagenes): array
    {
        $urls = [];

        foreach ($imagenes as $imagen) {
            if ($imagen instanceof UploadedFile) {
                $urls[] = $this->procesarImagen($imagen, 'instalaciones');
            }
        }

        return $urls;
    }

    // Guarda la imagen en el disco configurado (FILESYSTEM_DISK: s3 o public) y retorna su enlace
    private function procesarImagen(UploadedFile $file, string $carpeta): string
    {
        $disk = config('filesystems.default', 'public');
        $path = $file->store($carpeta, $disk);

        return Storage::disk($disk)->url($path);
    }
}
