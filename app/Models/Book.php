<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;

#[Fillable(['author_id', 'title', 'description', 'year', 'price', 'old_price'])]
class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function favorited(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'price' => MoneyCast::class,
            'old_price' => MoneyCast::class,
        ];
    }

    #[Scope]
    protected function sortBy(Builder $query, ?string $sort): void
    {
        $sort = $sort ?? '-created_at';
        $sortMethod = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        $query->orderby($column, $sortMethod);
    }

    #[Scope]
    protected function ofAuthor(Builder $query, ?int $authorId): void
    {
        $query->where('author_id', $authorId);
    }

    #[Scope]
    protected function ofGenre(Builder $query, int $genreId): void
    {
        $query->whereHas('genres', function (Builder $query) use ($genreId) {
            $query->where('genres.id', $genreId);
        });
    }

    #[Scope]
    protected function ofYearFrom(Builder $query, int $yearFrom): void
    {
        $query->where('year', '>=', $yearFrom);
    }

    #[Scope]
    protected function ofYearTo(Builder $query, int $yearTo): void
    {
        $query->where('year', '<=', $yearTo);
    }

    #[Scope]
    protected function ofPriceFrom(Builder $query, float $priceFrom): void 
    {
        $priceFromDb = MoneyCast::toCents($priceFrom);
        $query->where('price', '>=', $priceFromDb);
    }

    #[Scope]
    protected function ofPriceTo(Builder $query, float $priceTo): void 
    {
        $priceFromDb = MoneyCast::toCents($priceTo);
        $query->where('price', '<=', $priceFromDb);
    }
}
