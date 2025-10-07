/*Código para seleccionar el tipo de cuenta que se desea usar*/ 
function irCuenta() {
    window.location = '/cuenta'
  }
function irInvitado() {
    window.location = '/invitado'
  }
function irLogin() {
    window.location = '/login'
  }
  function irOpInvitado(){
    window.location = '/invitado'
  }
  function irAdeudos(){
    window.location = '/adeudos'
  }
  function irPagos(){
    window.location = '/pagos'
  }
  function irCurp(){
    window.open('https://www.gob.mx/curp/');
  }
  function irAgregarCuenta(){
    window.location = '/registration'
  }
  function irAgregarPropietario(){
    window.location = '/propietarios/crear'
  }
  function volverProp(){
    window.location = '/admin.home'
  }

  
/*Código para la navbar*/
document.addEventListener('DOMContentLoaded', function() {
  const currentLocation = location.href;
  const menuItem = document.querySelectorAll('a');
  const menuLength = menuItem.length;
  for (let i = 0; i < menuLength; i++) {
      if (menuItem[i].href === currentLocation) {
          menuItem[i].classList.add("active");
      }
  }
});


/*Código para la visita guiada*/
document.addEventListener('DOMContentLoaded', function () {
  if (document.getElementById('homed')) {
  introJs().setOptions({
    showBullets: false,
    showProgress: true,
    exitOnOverlayClick: false,
    exitOnEsc: false,
    tooltipClass: 'guiaestilo',
    prevLabel: 'Anterior',
    nextLabel: 'Siguiente',
    doneLabel: 'Finalizar',
      steps: [
        {
          title: '¡Bienvenido!',
          intro: '¿Deseas comenzar una visita guida por el sitio?'
        },
        {
          element: '.sobrenosotros',
          title: '¡Cónocenos!',
          intro: 'En esta sección encontrarás información acerca de la página web.'
        },
        {
          element: '.titleactions',
          title: '¿Qué puedo hacer?',
          intro: 'En esta sección podrás ver todo las acciones que tu tipo de cuenta puede hacer.'
        },
        {
          element: '#historial',
          title: 'Accede a los adeudos',
          intro: 'Al dar clic se te reenviará para que puedas ver todos los adeudos con los que cuentan los habitantes.'
        },
        {
          element: '#pagar',
          title: 'Paga',
          intro: 'Al dar clic se te reenviará para que selecciones el aduedo al cual quieres pagar.'
        },
        {
          element: '#control',
          title: 'Accede a los pagos',
          intro: 'Al dar clic se te reenviará a la sección en donde podrás encontrar todos los pagos de los habitantes.',
        },
        {
          element: '.dudas',
          title: 'Dudas y comentarios',
          intro: '¿La página presenta errores o cuentas con alguna duda? Háznoslo saber.',
        },
    ]
  }).start();
}
});
document.addEventListener('DOMContentLoaded', function () {
  if (document.getElementById('homeadmin')) {
  introJs().setOptions({
    showBullets: false,
    showProgress: true,
    exitOnOverlayClick: false,
    exitOnEsc: false,
    tooltipClass: 'guiaestilo',
    prevLabel: 'Anterior',
    nextLabel: 'Siguiente',
    doneLabel: 'Finalizar',
      steps: [
        {
          title: '¡Bienvenido! Admin',
          intro: '¿Deseas comenzar una visita guida por el sitio?'
        },
        {
          element: '.sobrenosotros',
          title: '¡Cónocenos!',
          intro: 'En esta sección encontrarás información acerca de la página web.'
        },
        {
          element: '.titleactions',
          title: '¿Qué puedo hacer?',
          intro: 'En esta sección podrás ver todo las acciones que tu tipo de cuenta puede hacer.'
        },
        {
          element: '#historial',
          title: 'Agrega nuevos usuarios',
          intro: 'Al dar clic podrás elegir entre agregar una cuenta para administrar o agregar un nuevo propietario.'
        },
        {
          element: '#verUsuarios',
          title: 'Ve información de usuarios',
          intro: 'Al dar clic se te reenviará para que puedas ver la información tanto de cuentas administrativas como de propietarios.'
        },
        {
          element: '#control',
          title: 'Agrega monto o paga',
          intro: 'Al dar clic se te reenviará a la sección en donde podrás elegir entre agregar un nuevo monto por pagar o pagar algún adeudo de un propietario.',
        },
        {
          element: '.dudas',
          title: '¿Necesitas buscar una CURP?',
          intro: 'Al dar clic se te enviará a la página oficial para que puedas buscarla.',
        },
    ]
  }).start();
}
});
document.addEventListener('DOMContentLoaded', function () {
  if (document.getElementById('homein')) {
  introJs().setOptions({
    showBullets: false,
    showProgress: true,
    exitOnOverlayClick: false,
    exitOnEsc: false,
    tooltipClass: 'guiaestilo',
    prevLabel: 'Anterior',
    nextLabel: 'Siguiente',
    doneLabel: 'Finalizar',
      steps: [
        {
          title: '¡Bienvenido!',
          intro: '¿Deseas comenzar una visita guida por el sitio?'
        },
        {
          element: '.sobrenosotros',
          title: '¡Cónocenos!',
          intro: 'En esta sección encontrarás información acerca de la página web.'
        },
        {
          element: '#curpin',
          title: '¿Qué puedo hacer?',
          intro: 'En esta sección podrás ingresar una CURP y así ver si alguien tiene adeudos.'
        },
        {
          element: '.invitadoNota',
          title: 'Accede a los adeudos',
          intro: 'En caso de que el propietario con la CURP que ingresaste anteriormente tenga algún adeudo, aparecerán en esta tabla.'
        },
    ]
  }).start();
}
});
/*Funciones para la vista de historial*/
function openModal(modalId) {
  document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
  document.getElementById(modalId).style.display = 'none';
}

window.onclick = function(event) {
  var modals = document.querySelectorAll('.modaladmin');
  modals.forEach(function(modal) {
      if (event.target == modal) {
          modal.style.display = 'none';
      }
  });
}

/*Funcion para ir sumando cuanodo se agrega un valor al input de montoexra*/
const montoInput = document.getElementById('monto');
const montoExtraInput = document.getElementById('montoextra');
const totalInput = document.getElementById('total');
const montoFijo = parseFloat(montoInput.value) || 0;
function actualizarTotal() {
    const montoExtra = parseFloat(montoExtraInput.value) || 0;
    const total = montoFijo + montoExtra;
    totalInput.value = total.toFixed(2);
}
montoExtraInput.addEventListener('input', actualizarTotal);
actualizarTotal();






