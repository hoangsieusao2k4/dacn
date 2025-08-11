<?php

use App\Models\Category;

function getCategoryDepth($category)
{
    $depth = 0;
    while ($category->parent) {
        $depth++;
        $category = $category->parent;
    }
    return $depth;
}

function getCategoryIndentName($category)
{
    $indent = str_repeat('--', getCategoryDepth($category));
    return $indent . ' ' . $category->name;
}
if (!function_exists('category_recursive_options')) {
    function category_recursive_options($categories, $parentId = null, $prefix = '', $selected = null)
    {
        foreach ($categories as $category) {
            if ($category->parent_id == $parentId) {
                $isSelected = $selected == $category->id ? 'selected' : '';
                echo "<option value='{$category->id}' {$isSelected}>{$prefix}{$category->name}</option>";
                category_recursive_options($categories, $category->id, $prefix . '-- ', $selected);
            }
        }
    }
}
// Hàm kiểm tra parent_id có phải là con của danh mục đang sửa không

function isChildOf(Category $parent, Category $child)
{
    while ($child->parent) {
        if ($child->parent->id == $parent->id) {
            return true;
        }
        $child = $child->parent;
    }
    return false;
}
function renderCategoryOptions($categories, $selectedId = null, $parentId = null, $prefix = '')
{
    foreach ($categories as $category) {
        if ($category->parent_id == $parentId) {
            echo '<option value="' . $category->id . '" ' . ($selectedId == $category->id ? 'selected' : '') . '>'
                . $prefix . ' ' . $category->name . '</option>';
            renderCategoryOptions($categories, $selectedId, $category->id, $prefix . '--');
        }
    }
}


