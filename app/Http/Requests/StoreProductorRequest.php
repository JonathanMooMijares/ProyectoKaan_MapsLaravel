<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Nombre_Negocio' => 'required|string|max:100',
            'ID_Categoria' => 'required|exists:categorias_productos,ID_Categoria', // <-- ojo: en tu código dice 'categorias'
            'Tipo_Actividad' => 'required|in:Agricultura,Ganadería,Apicultura,Pesca,Artesanías,Turismo_Rural',
            'Logo_URL' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'Imagenes_Instalaciones' => 'nullable|array',
            'Imagenes_Instalaciones.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'Descripcion_Negocio' => 'nullable|string',
            'Slogan' => 'nullable|string|max:200',
            'ID_Gubernamental' => 'nullable|string',
            'Programa_Apoyo' => 'nullable|string',
            'Certificacion_Verde' => 'nullable|boolean',
        ];
    }
}
