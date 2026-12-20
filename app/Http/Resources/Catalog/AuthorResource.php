<?php

namespace App\Http\Resources\Catalog;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Author
 */
class AuthorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'middle_name' => $this->middle_name,
            'biography' => $this->biography,
            'books_count' => $this->whenHas('books_count'),
            'last_year_book' => $this->whenHas('books_max_year'),
            'books' => BookResource::collection(
                $this->whenLoaded('books')
            ),
            'media' => $this->getFirstMediaUrl('avatar'),
        ];
    }
}
