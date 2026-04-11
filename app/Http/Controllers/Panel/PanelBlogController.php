<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PanelBlogController extends Controller
{
    public function create()
    {
        return view('panel.blogs.crear');
    }

    public function index()
{
    $blogs = Blog::orderByDesc('idBlog')->get();

    return view('panel.blogs.lista.index', compact('blogs'));
}

   public function store(Request $request)
{
    $request->validate([
        'titulo' => ['required'],
        'autor' => ['required'],
        'fecha' => ['required'],
        'desc_corta' => ['required'],
        'desc_larga' => ['required'],
        'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    ]);

    $rutaImagen = null;

    if ($request->hasFile('imagen')) {

        $archivo = $request->file('imagen');

        $manager = new ImageManager(new Driver());
        $imagen = $manager->read($archivo->getPathname());

        $width = $imagen->width();
        $height = $imagen->height();

      
        if ($width > $height) {
            // Horizontal
            $imagen->cover(1200, 675);
        } else {
            // vertical
            $imagen->cover(1200, 675);
        }

        $nombre = time() . '_' . uniqid() . '.jpg';
        $destino = public_path('admin/fotos/fotos_blog');

        if (!file_exists($destino)) {
            mkdir($destino, 0777, true);
        }

        $imagen->toJpeg(85)->save($destino . '/' . $nombre);

        $rutaImagen = 'fotos/fotos_blog/' . $nombre;
    }

    Blog::create([
        'titulo' => $request->titulo,
        'desc_corta' => $request->desc_corta,
        'desc_larga' => $request->desc_larga,
        'imagen' => $rutaImagen,
        'autor' => $request->autor,
        'fecha' => $request->fecha,
        'activo' => 1,
    ]);

    return back()->with('success', 'Blog creado correctamente');
}





 public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('panel.blogs.editar', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'desc_corta' => ['required', 'string'],
            'desc_larga' => ['required', 'string'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $rutaImagen = $blog->imagen;

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');

            $manager = new ImageManager(new Driver());
            $imagen = $manager->read($archivo->getPathname());

            $width = $imagen->width();
            $height = $imagen->height();

            if ($width > $height) {
                $imagen->cover(1200, 675);
            } else {
                $imagen->cover(1000, 1000);
            }

            $nombre = time() . '_' . uniqid() . '.jpg';
            $destino = public_path('admin/fotos/fotos_blog');

            if (!file_exists($destino)) {
                mkdir($destino, 0777, true);
            }

            $imagen->toJpeg(85)->save($destino . '/' . $nombre);

            $rutaImagen = 'fotos/fotos_blog/' . $nombre;
        }

        $blog->update([
            'titulo' => $request->titulo,
            'desc_corta' => $request->desc_corta,
            'desc_larga' => $request->desc_larga,
            'imagen' => $rutaImagen,
            'autor' => $request->autor,
            'fecha' => $request->fecha,
        ]);

        return redirect()
            ->route('panel.blogs.editar', $blog->idBlog)
            ->with('success', 'Blog actualizado correctamente.');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        $blog->update([
            'activo' => 0
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Blog eliminado correctamente.'
        ]);
    }
}