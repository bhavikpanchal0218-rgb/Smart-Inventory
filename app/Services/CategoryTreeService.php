<?php

namespace App\Services;

use App\Models\Category;

class CategoryTreeService
{
    public function get(): array
    {
        $key = 'categories.tree.v1';
        $cached = cache()->get($key);

        if ($cached !== null) {
            return $cached;
        }

        $categories = Category::query()
            ->select('id', 'name', 'parent_id', 'slug', 'is_active')
            ->orderBy('name')
            ->get();

        if ($categories->isEmpty()) {
            return [];
        }

        $children = [];
        foreach ($categories as $category) {
            $children[$category->parent_id ?? 0][] = $category;
        }

        $buildTree = function (int $parentId, array $ancestors = []) use (&$buildTree, $children): array {
            $tree = [];

            foreach ($children[$parentId] ?? [] as $category) {
                // Avoid an endless walk if corrupt data contains a parent cycle.
                if (isset($ancestors[$category->id])) {
                    continue;
                }

                $nextAncestors = $ancestors;
                $nextAncestors[$category->id] = true;
                $nested = $buildTree($category->id, $nextAncestors);

                if (! $category->is_active) {
                    foreach ($nested as $child) {
                        $tree[] = $child;
                    }

                    continue;
                }

                $tree[] = [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'children' => $nested,
                ];
            }

            return $tree;
        };

        $tree = $buildTree(0);

        if ($tree !== []) {
            cache()->put($key, $tree, now()->addMinutes(30));
        }

        return $tree;
    }
}
