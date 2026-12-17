<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Support\Search\SearchIndex;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Renderless;
use Livewire\Component;

final class DocumentationSearch extends Component
{
    /** @return array{results: list<object>, suggestion: ?string}|null */
    #[Renderless]
    public function search(string $query, SearchIndex $index): ?array
    {
        try {
            return $index->search($query);
        } catch (QueryException) {
            return null;
        }
    }

    public function render(): View
    {
        return view('livewire.documentation-search');
    }
}
