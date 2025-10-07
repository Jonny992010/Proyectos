<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Propietario;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class PagoController extends Controller
{
    protected $pagos;
    public function __construct(Pago $pagos)
    {
        $this->pagos = $pagos;
    }

    public function index()
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
            {
                $layout = 'admin.navegationbaradmin';
            }
            else if(Auth::User()->role == '1')
            {
                $layout = 'navegationbar';
            }
            $pagos = $this->pagos->with('propietario')->get();
            $pagado = $pagos->filter(function($pago) {
                return $pago->estado == 2;
            });
            return view('admin.pagos.lista', ['pagado' => $pagado, 'layout' => $layout]);

        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }

    public function enDeuda()
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
                {
                    $layout = 'admin.navegationbaradmin';
                }
                else if(Auth::User()->role == '1')
                {
                    $layout = 'navegationbar';
                }
                $pagos = $this->pagos->with('propietario')->get();
                $sinPagar = $pagos->filter(function($pago) {
                    return $pago->estado == 1;
                });
                $sinPagarUnico = $sinPagar->unique('curp');
                return view('admin.pagos.adeudos', ['sinPagar' => $sinPagarUnico, 'layout' => $layout]);
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }
    /*Función para buscar y mostrar solamente aquellos pagos ya acreditados*/
    public function searchPagado(Request $request){
        $searchPagado = $request->searchPagado;
    
        $query = Pago::query();
    
        if (!empty($searchPagado)) {
            $query->where(function($q) use ($searchPagado) {
                $q->where('curp', '=', $searchPagado)
                  ->orWhere('fecha', '=', $searchPagado)
                  ->orWhere('fechadepago', '=', $searchPagado);
            })
            ->where('estado', '=', 2); 
        } else {
            $query->where('estado', '=', 2);
        }
        if(Auth::User()->role == '2')
            {
                $layout = 'admin.navegationbaradmin';
            }
            else if(Auth::User()->role == '1')
            {
                $layout = 'navegationbar';
            }
        $pagado = $query->get();
        return view('admin.pagos.lista', compact('pagado','layout'));
    }

    public function searchAdeudosEnGeneral(Request $request)
    {
        $search = $request->search;
        $query = Pago::query()->with('propietario');
        if (!empty($search)) {
            $terminos = explode(' ', $search);
            $query->whereHas('propietario', function($q) use ($terminos, $search) {
                if (count($terminos) === 3) {
                    $q->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%')
                    ->where('apellido2', 'like', '%' . $terminos[2] . '%');
                } else if (count($terminos) === 2) {
                    $q->where('nombrepropietario', 'like', '%' . $terminos[0] . '%')
                    ->where('apellido1', 'like', '%' . $terminos[1] . '%');
                } else if (count($terminos) === 1) {
                    $q->where('nombrepropietario', 'like', '%' . $search . '%')
                    ->orWhere('apellido1', 'like', '%' . $search . '%')
                    ->orWhere('apellido2', 'like', '%' . $search . '%');
                }
            })
            ->where('estado', '=', 1);
        } else {
            $query->where('estado', '=', 1);
        }
        $sinPagar = $query->get()->unique('curp');
        if (auth()->check()) {
            $layout = Auth::user()->role == '2' ? 'admin.navegationbaradmin' : 'navegationbar';
            return view('admin.pagos.adeudos', compact('sinPagar', 'layout'));
        } else {
            return view('/invitado', compact('sinPagar'));
        }
    }

    public function search(Request $request){
        $search = $request->search;
    
        $query = Pago::query();
    
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('curp', '=', $search)
                  ->orWhere('fecha', '=', $search); 
            })
            ->where('estado', '=', 1); 
        } else {
            $query->where('estado', '=', 1);
        }
        $sinPagar = $query->get();
        if (auth()->check()) {
            if(Auth::User()->role == '2')
            {
                $layout = 'admin.navegationbaradmin';
            }
            else if(Auth::User()->role == '1')
            {
                $layout = 'navegationbar';
            }
            return view('admin.pagos.adeudos', compact('sinPagar','layout'));
        } else {
            return view('/invitado', compact('sinPagar'));
        }
    }

    public function verPropietariosEnDeuda($curp)
    {
        if(Auth::check()){
            $layout = Auth::user()->role == '2' ? 'admin.navegationbaradmin' : 'navegationbar';
            $pagos = $this->pagos->with('propietario')
                                 ->whereHas('propietario', function ($query) use ($curp) {
                                     $query->where('curp', $curp);
                                 })
                                 ->get();
            $sinPagar = $pagos->filter(function($pago) {
                return $pago->estado == 1;
            });
            $primerPago = $sinPagar->first();
    
            return view('admin.pagos.adeudosPorUsuario', [
                'sinPagar' => $sinPagar, 
                'layout' => $layout,
                'primerPago' => $primerPago
            ]);
        }
    
        return redirect('login')->withSuccess('No tienes acceso a esta página');
    }

    public function verPropietariosPagos($curp)
    {
        if(Auth::check()){
            $layout = Auth::user()->role == '2' ? 'admin.navegationbaradmin' : 'navegationbar';
            $pagos = $this->pagos->with('propietario')
                                 ->whereHas('propietario', function ($query) use ($curp) {
                                     $query->where('curp', $curp);
                                 })
                                 ->get();
            $pagado = $pagos->filter(function($pago) {
                return $pago->estado == 2;
            });
            $primerPago = $pagado->first();
    
            return view('admin.pagos.pagosPorUsuario', [
                'pagado' => $pagado, 
                'layout' => $layout,
                'primerPago' => $primerPago
            ]);
        }
    
        return redirect('login')->withSuccess('No tienes acceso a esta página');
    }
    
    public function create()
    {
        if(Auth::check()){
            $propietarios = Propietario::select('curp','nombrecalle','numero','nombrepropietario','apellido1','apellido2')->get();
            return view('admin.pagos.crear')->with('propietarios',$propietarios);
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }

    public function store(Request $request)
    {

        /*$pago = new Pago($request->all());
        $pago->save();
        return redirect()->action([PagoController::class, 'enDeuda']);*/
        $request->validate([
            
            'fecha' => 'required|date',
            'fechadepago' => 'nullable|date',
            'monto' => 'required|numeric',
            'montoextra' => 'nullable|numeric',
            'razonextra' => 'nullable|max:255',
            'estado' => 'required|numeric'

        ]);
        $curp = $request->input('curp');
        $fecha = $request->input('fecha');
        $fechadepago = $request->input('fechadepago');
        $monto = $request->input('monto');
        $montoextra = $request->input('montoextra');
        $razonextra = $request->input('razonextra');
        $estado = $request->input('estado');

        if (is_null($curp)) {
            $propietarios = Propietario::all();
    
            $adeudos = [];
            foreach ($propietarios as $propietario) {
                $adeudos[] = [
                    'curp' => $propietario->curp,
                    'fecha' => $fecha,
                    'fechadepago' => $fechadepago,
                    'monto' => $monto,
                    'montoextra' => $montoextra,
                    'razonextra' => $razonextra,
                    'estado' => $estado,
                ];
            }
            Pago::insert($adeudos);
        } else {
            Pago::create([
                'curp' => $curp,
                'fecha' => $fecha,
                'fechadepago' => $fechadepago,
                'monto' => $monto,
                'montoextra' => $montoextra,
                'razonextra' => $razonextra,
                'estado' => $estado,
            ]);
        }
    
        return redirect()->action([PropietarioController::class, 'verAdeudosPropietarios'])->with('success', 'Monto agregado');
    }
    

    public function show(string $id)
    {
        $pago = $this->pagos->with('propietario')->find($id);
        return view('admin.pagos.ver', ['pago' => $pago]);

    }

    public function generatePDF(string $idpago)
    {
    $pago = $this->pagos->with('propietario')->find($idpago);
    $pdf = PDF::loadView('admin.pagos.comprobante', ['pago' => $pago]);
    return $pdf->download('comprobante.pdf');
    }


    public function edit(string $id)
    {
        $pago = $this->pagos->find($id);
        $propietarios = Propietario::select('curp')->get();
        return view('admin.pagos.editar')->with([
            'pago' => $pago,
            'propietarios' => $propietarios,
        ]);
        
    }

    public function update(Request $request, string $id)
    {
        $pago = Pago::find($id);
        $pago->fill($request->all());
        $pago->save();
        return redirect()->route('pdfredirect', ['idpago' => $id]);
    }


    public function destroyAdeudo(string $id)
    {
        $pago = Pago::find($id);
        $curp = $pago->propietario->curp;
        $pago->delete();
        return redirect()->route('verPropietariosEnDeuda', ['curp' => $curp]);
    }
    
    public function destroy(string $id)
    {
        $pago = Pago::find($id);
        $curp = $pago->propietario->curp;
        $pago->delete();
        return redirect()->route('verPropietariosPagos', ['curp' => $curp]);
    }
}
