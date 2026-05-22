<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(Auth::check()){
            $user = Auth::user();
            if ($user->rol !== 'admin') {
                return redirect('/')->with('adminError', 'No tienes permisos de administrador');
            }
            $usuarios = Usuario::orderBy('id')->paginate(10);
            return view('usuarios.list', compact('usuarios'));
        }else{
            return redirect('/login');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
           'username' => 'required|string|max:100|unique:usuarios,username',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'password' => 'required|string|min:6', 
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'rol' => ['required', Rule::in(['user', 'admin'])],
        ]);

         // Handle image upload
         $imagenPath = null;
         $imagenName = null;
         if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
             $extension = $request->file('imagen')->getClientOriginalExtension();
             $hashedName = md5(time() . $request->file('imagen')->getClientOriginalName()) . '.' . $extension;
             $imagenPath = $request->file('imagen')->move(public_path('media/perfilUsuarios'), $hashedName);
             $imagenName = basename($imagenPath);
         }

        $usuario = new Usuario();
        $usuario->username = $request->username;
        $usuario->correo = $request->correo;
        $usuario->password = Hash::make($request->password);
        $usuario->imagen = $imagenName ?? 'default.png'; 
        $usuario->rol = $request->rol; 

        $usuario->save();

        return redirect()->route('usuarios.list');
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $usuario)
    {
        $usuario = Usuario::find($usuario);
        return $usuario;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Usuario $usuario)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',  // Ensure username is provided and not empty
            'correo' => 'required|email|max:150',  // Valid email
            'rol' => ['required', Rule::in(['user', 'admin'])],  // Validate the 'rol' field to only be 'user' or 'admin'
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',  // Optional image validation
        ]);

        $usuario->username = $validated['username'];
        $usuario->correo = $validated['correo'];
        if($request->rol<>''){
            $usuario->rol = $validated['rol'];
        }

        $imagenPath = null;
        $imagenName = null;
        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            $extension = $request->file('imagen')->getClientOriginalExtension();
            $hashedName = md5(time() . $request->file('imagen')->getClientOriginalName()) . '.' . $extension;
            $imagenPath = $request->file('imagen')->move(public_path('media/perfilUsuarios'), $hashedName);
            $imagenName = basename($imagenPath);
            $usuario->imagen = $imagenName;
        }

        $usuario->save();

        return redirect()->route('usuarios.list');
    }

    public function updatePassword(Request $request, Usuario $usuario)
    {
        $usuario->password = Hash::make($request->password);

        $usuario->save();

        return view('usuarios.edit', compact('usuario'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.list');
    }

    public function authenticatedUser(Request $request){
        // Return the currently authenticated user as a JSON response
        if (!Auth::check()) {
            return response()->json(['message' => 'Usuario no autenticado'], 401);
        }
        
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Usuario no autenticado'], 401);
        }
    
        return response()->json([
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'correo' => $user->correo,
                'rol' => $user->rol,
                'imagen' => $user->imagen,
            ],
        ]);
    }


    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100|unique:usuarios,username',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'password' => 'required|string|min:6|confirmed', // 'password_confirmation' must be included in the form
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // Validate image upload
            'rol' => ['required', Rule::in(['user', 'admin'])],
        ]);

        // Handle image upload
        $imagenPath = null;
        $imagenName = null;
        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            $extension = $request->file('imagen')->getClientOriginalExtension();
            $hashedName = md5(time() . $request->file('imagen')->getClientOriginalName()) . '.' . $extension;
            $imagenPath = $request->file('imagen')->move(public_path('media/perfilUsuarios'), $hashedName);
            $imagenName = basename($imagenPath);
        }

        $usuario = new Usuario();
        $usuario->username = $request->username;
        $usuario->correo = $request->correo;
        $usuario->password = Hash::make($request->password);
        $usuario->imagen = $imagenName ?? 'default.png'; 
        $usuario->rol = 'user'; 
        $usuario->save();
        
        return response()->json(['message' => 'Kontua ondo sortu egin duzu! '], 201);
    }

    public function login(Request $request){
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required|string|min:6'
        ]);
        
        $credentials = [
            'correo' => $request->correo,
            'password' => $request->password
        ];
    
        $user = Usuario::where('correo', $request->correo)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Emaila edo pasahitza okerrak dira.'], 401);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
        }

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'correo' => $user->correo,
                'rol' => $user->rol,
                'imagen' => $user->imagen,
            ],
        ]);
    }
}
