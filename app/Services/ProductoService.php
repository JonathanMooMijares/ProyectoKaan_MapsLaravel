<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductoRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductoService
{
    protected $repository;

    public function __construct(ProductoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarProductos(array $filters, int $limitPerPage)
    {
        return $this->repository->getAll($filters, $limitPerPage);
    }

    public function obtenerProducto(int $id)
    {
        return $this->repository->getById($id);
    }

    public function crearProducto(array $data)
    {
        if (isset($data['URLs_Imagenes']) && is_array($data['URLs_Imagenes'])) {
            $data['URLs_Imagenes'] = $this->procesarImagenes($data['URLs_Imagenes']);
        }

        return $this->repository->create($data);
    }

    public function actualizarProducto(int $id, array $data)
    {
        if (isset($data['URLs_Imagenes']) && is_array($data['URLs_Imagenes'])) {
            $data['URLs_Imagenes'] = $this->procesarImagenes($data['URLs_Imagenes']);
        }

        return $this->repository->update($id, $data);
    }

    public function eliminarProducto(int $id)
    {
        return $this->repository->delete($id);
    }

    // Guarda las imágenes en el disco configurado (FILESYSTEM_DISK: s3 o public) y retorna sus URLs.
    private function procesarImagenes(array $imagenes): array
    {
        $disk = config('filesystems.default', 'public');
        $urls = [];

        foreach ($imagenes as $image) {
            if ($image instanceof UploadedFile) {
                $path = $image->store('productos', $disk);
                $urls[] = Storage::disk($disk)->url($path);
            }
        }

        return $urls;
    }
}
