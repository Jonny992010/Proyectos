<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Propietario extends Model
{
    use HasFactory;

    protected $table = "propietarios";
    protected $primaryKey = 'curp';
    protected $fillable = ['curp','nombrepropietario','apellido1','apellido2','nombrecalle','numero','localidad','correo','telefonofijo','celular'];
    public $incrementing = false;
     
    public function ObtenerPropietarios()
    {
        return Propietario::all();
    }
    public function ObtenerPropietariosPorCurp($curp)
    {
        return Propietario::find($curp);
    }
    public function pago()
    {
    return $this->belongsToMany(Pago::class, 'pago_propietario', 'propietario_curp', 'pago_idpago');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'curp');
    }

    public function getTotalDeudaAttribute()
    {
        return $this->pagos()->where('estado', 2)->sum('monto'); 
    }

}
