<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    public function addCommentToProduct($productId, Request $request)
    {
        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $comment = $product->comments()->create(['content' => $request->content]);

        return response()->json(['message' => 'Comment added to product', 'comment' => $comment]);
    }

    public function addCommentToCategory($categoryId, Request $request)
    {
        $category = Category::find($categoryId);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $comment = $category->comments()->create(['content' => $request->content]);

        return response()->json(['message' => 'Comment added to category', 'comment' => $comment]);
    }

    public function getProductComments($productId)
    {
        $product = Product::with('comments')->find($productId);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json(['comments' => $product->comments]);
    }

    public function getCategoryComments($categoryId)
    {
        $category = Category::with('comments')->find($categoryId);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json(['comments' => $category->comments]);
    }
}
