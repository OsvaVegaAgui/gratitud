<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class BlogController extends Controller
{
    public function resolver(Request $request, $accion, $id = null)
    {
        switch ($accion) {
            case 'lista':
                return $this->lista();

            case 'detalle':
                return $this->detalle($request, $id);

            default:
                abort(404);
        }
    }

    private function lista()
    {
        $blogs = DB::select('CALL buscarBlogsPagina()');
        $ultimosBlogs = DB::select('CALL buscarUltimosBlogs()');

        return view('web.blogs.index', [
            'blogs' => collect($blogs),
            'ultimosBlogs' => collect($ultimosBlogs),
        ]);
    }

    private function detalle(Request $request, $id)
    {
        $id = (int) $id;

        $blogArr = DB::select('CALL buscarBlogXidPagina(?)', [$id]);

        if (empty($blogArr)) {
            abort(404);
        }

        $blog = $blogArr[0];

        $anterior = DB::select(
            "SELECT idBlog, titulo FROM blogs WHERE idBlog < ? ORDER BY idBlog DESC LIMIT 1",
            [$id]
        );

        $siguiente = DB::select(
            "SELECT idBlog, titulo FROM blogs WHERE idBlog > ? ORDER BY idBlog ASC LIMIT 1",
            [$id]
        );

        return view('web.blogs.detalle', [
            'blog' => $blog,
            'anterior' => collect($anterior)->first(),
            'siguiente' => collect($siguiente)->first(),
        ]);
    }
}