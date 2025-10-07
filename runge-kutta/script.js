function evaluarFuncion(func, x, y) {
    return eval(func.replace(/x/g, `(${x})`).replace(/y/g, `(${y})`));
}

function rungeKutta(func, x0, y0, x, h) {
    let n = Math.ceil((x - x0) / h);
    let y = y0;
    let resultado = "Iteración | x | y\n";

    for (let i = 0; i <= n; i++) {
        let k1 = h * evaluarFuncion(func, x0, y);
        let k2 = h * evaluarFuncion(func, x0 + h / 2, y + k1 / 2);
        let k3 = h * evaluarFuncion(func, x0 + h / 2, y + k2 / 2);
        let k4 = h * evaluarFuncion(func, x0 + h, y + k3);

        y = y + (k1 + 2 * k2 + 2 * k3 + k4) / 6;
        x0 = x0 + h;

        resultado += `${i} | ${x0.toFixed(2)} | ${y.toFixed(6)}\n`;
    }
    return y;
}

function calcularSolucionExacta(solucion, x) {
    try {
        let expr = math.compile(solucion);
        return expr.evaluate({ x: x });
    } catch (error) {
        return "Error en la función exacta";
    }
}

function calcularRungeKutta() {
    let funcion = document.getElementById("funcion").value;
    let x0 = parseFloat(document.getElementById("x0").value);
    let y0 = parseFloat(document.getElementById("y0").value);
    let x = parseFloat(document.getElementById("x").value);
    let h = parseFloat(document.getElementById("h").value);
    let solExacta = document.getElementById("sol_exacta").value;

    let y_aprox = rungeKutta(funcion, x0, y0, x, h);
    let y_exacta = calcularSolucionExacta(solExacta, x);

    document.getElementById("resultado").textContent = `Aproximación: ${y_aprox.toFixed(6)}`;
    document.getElementById("resultado-exacto").textContent = `Solución exacta: ${y_exacta.toFixed(6)}`;
}
