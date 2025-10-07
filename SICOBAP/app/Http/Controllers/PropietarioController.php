<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Propietario;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PropietarioController extends Controller
{
    protected $propietarios; 
    public function __construct(Propietario $propietarios)
    {
        $this->propietarios = $propietarios;
    }

    public function index()
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
            {
                $propietarios = $this->propietarios->ObtenerPropietarios();
                return view('admin/propietarios/lista', ['propietarios' => $propietarios]);
            }
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');    
    }
    public function verAdeudosPropietarios()
    {
        if(Auth::check()){
            $propietarios = $this->propietarios->ObtenerPropietarios();
            return view('admin.pagos.adeudos', ['propietarios' => $propietarios]);
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');    
    }
    public function verPagosPropietarios()
    {
        if(Auth::check()){
            $propietarios = $this->propietarios->ObtenerPropietarios();
            return view('admin.pagos.lista', ['propietarios' => $propietarios]);
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');    
    }


    public function searchP(Request $request){
        $search = $request->search;

        $query = Propietario::query();

        if (!empty($search)) {
            $terminos = explode(' ', $search);
            if (count($terminos) === 3) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%')
                    ->where('apellido2', 'like', '%' . $terminos[2] . '%');
            } else if (count($terminos) === 2) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%');
            } else if (count($terminos) === 1) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->orWhere('apellido1', 'like', '%' . $terminos[0] . '%')
                    ->orWhere('apellido2', 'like', '%' . $terminos[0] . '%');
            }
        }
        $propietarios = $query->get();

        if (auth()->check()) {
            $layout = Auth::user()->role == '2' ? 'admin.navegationbaradmin' : 'navegationbar';
            return view('admin.propietarios.lista', compact('propietarios', 'layout'));
        } else {
            return view('/invitado', compact('propietarios'));
        }
    }

    public function searchUsuarios(Request $request)
    {
        $search = $request->search;

        $query = Propietario::query();

        if (!empty($search)) {
            $terminos = explode(' ', $search);
            if (count($terminos) === 3) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%')
                    ->where('apellido2', 'like', '%' . $terminos[2] . '%');
            } else if (count($terminos) === 2) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%');
            } else if (count($terminos) === 1) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->orWhere('apellido1', 'like', '%' . $terminos[0] . '%')
                    ->orWhere('apellido2', 'like', '%' . $terminos[0] . '%');
            }
        }
        $propietarios = $query->get();

        if (auth()->check()) {
            $layout = Auth::user()->role == '2' ? 'admin.navegationbaradmin' : 'navegationbar';
            return view('admin.pagos.adeudos', compact('propietarios', 'layout'));
        } else {
            return view('/invitado', compact('propietarios'));
        }
    }

    public function searchUsuariosPagos(Request $request)
    {
        $search = $request->search;

        $query = Propietario::query();

        if (!empty($search)) {
            $terminos = explode(' ', $search);
            if (count($terminos) === 3) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%')
                    ->where('apellido2', 'like', '%' . $terminos[2] . '%');
            } else if (count($terminos) === 2) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%');
            } else if (count($terminos) === 1) {
                $query->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->orWhere('apellido1', 'like', '%' . $terminos[0] . '%')
                    ->orWhere('apellido2', 'like', '%' . $terminos[0] . '%');
            }
        }
        $propietarios = $query->get();

        if (auth()->check()) {
            $layout = Auth::user()->role == '2' ? 'admin.navegationbaradmin' : 'navegationbar';
            return view('admin.pagos.lista', compact('propietarios', 'layout'));
        } else {
            return view('/invitado', compact('propietarios'));
        }
    }



    public function create()
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
            {
                return view('admin/propietarios/crear');
            }
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');   
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'curp' => 'required|unique:propietarios|max:18|min:18',
            'nombrepropietario' => 'required|max:255|',
            'apellido1' => 'required|max:255|',
            'apellido2' => 'nullable|string|max:255|',
            'nombrecalle' => 'required|max:255|',
            'numero' => 'required|max:255',
            'localidad' => 'required|numeric',
            'correo' => 'nullable|email|max:255',
            'telefonofijo' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:255'
        ],[
            'curp.required' => 'El campo CURP es obligatorio.',
            'curp.unique' => 'Esta CURP ya está registrada.',
            'curp.max' => 'CURP ingresada no válida, sobrepasa los 18 caracteres.',
            'curp.min' => 'CURP ingresada no válida, deben ser al menos 18 caracteres',
            'nombrepropietario.required' => 'El campo "Nombre" es obligatorio.',
            'apellido1.required' => 'El campo "Primer apellido" es obligatorio.',
            'nombrecalle.required' => 'El campo "Calle" es obligatorio.',
            'numero.required' => 'El campo "Número" es obligatorio.',
            'localidad.required' => 'El campo "Localidad" es obligatorio.',
            'correo.email' => 'El email ingresado no es válido.',
            

        ]);
        $propietario = new Propietario($validated);
        $propietario->save();
        return redirect()->action([PropietarioController::class, 'index']);
    }

    public function show(string $id)
    {
        $propietario = $this->propietarios->ObtenerPropietariosPorCurp($id);
        return view('admin/propietarios/ver', ['propietario' => $propietario]);
    }

    public function edit(string $id)
    {
        $propietario = $this->propietarios->ObtenerPropietariosPorCurp($id);
        return view('admin/propietarios/editar', ['propietario' => $propietario]);
    }

    public function update(Request $request, string $id)
    {
        $propietario = Propietario::find($id);
        $propietario->fill($request->all());
        $propietario->save();
        return redirect()->action([PropietarioController::class, 'index']);
    }

    public function destroy(string $id)
    {
        $propietario = Propietario::find($id);
        $propietario->delete();
        return redirect()->action([PropietarioController::class, 'index']);
    }
}
