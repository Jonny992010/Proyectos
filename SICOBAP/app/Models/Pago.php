<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;
    protected $table = "pagos";
    protected $fillable = ['fecha','fechadepago','monto','montoextra','razonextra','estado','curp'];
    protected $hidden = ['idpago'];
    protected $primaryKey = 'idpago';
    public $timestamps = false;

    public function propietarios()
    {
        return $this->belongsToMany(Propietario::class, 'pago_propietario', 'pago_idpago', 'propietario_curp','curp');
    }
    public function propietario()
    {
        return $this->belongsTo(Propietario::class, 'curp');
    }

    public function ObtenerPagos()
    {
        return Juego::with(['user','propietario'])->get();
    }
    public function ObtenerPagosPorId($idpago)
    {
        return Juego::with(['user','propietario'])->find($idpago);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'role');
    }
    /*public function scopeSearch($query, $valor){
        return $query->where('curp','like',"%$valor")
        ->orWhere('fecha','like',"$valor");
    }*/
}
