<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Inscripciones Gym - Premium</title>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    background:radial-gradient(circle at center,#0c1f2d 0%,#050b11 100%);
    overflow:hidden;
    position:relative;
}

/* FONDO */
body::before{
    content:'';
    position:absolute;
    width:100%;
    height:100%;
    background:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1920') no-repeat center center/cover;
    opacity:.15;
    z-index:-1;
}

/* CONTENEDOR */
.wrapper{
    position:relative;
    width:950px;
    height:650px;
    background:rgba(15,36,56,.85);
    border:3px solid #00eaff;
    border-radius:24px;
    overflow:hidden;
    backdrop-filter:blur(10px);

    box-shadow:
    0 0 25px rgba(0,234,255,.25),
    inset 0 0 15px rgba(0,234,255,.1);
}

/* BOTONES */
.nav-btn{
    position:absolute;
    top:25px;
    z-index:10;

    display:flex;
    align-items:center;
    gap:8px;

    padding:10px 18px;

    border-radius:30px;

    background:rgba(5,16,26,.7);

    border:1px solid rgba(0,234,255,.4);

    color:#00eaff;

    text-decoration:none;

    font-size:13px;
    font-weight:700;

    transition:.3s;

    cursor:pointer;
}

.nav-btn:hover{
    background:#00eaff;
    color:#05101a;
}

.ventas-btn{left:25px;}
.registro-btn{left:140px;}
.seciones-btn{left:275px;}

.exit-btn{
    right:25px;
}

.exit-btn:hover{
    background:#ff2e63;
    border-color:#ff2e63;
    color:#fff;
}

/* FORM */
.form-box{
    position:absolute;
    left:55px;
    top:50%;
    transform:translateY(-50%);
    width:430px;
    transition:.4s;
}

.hidden{
    opacity:0;
    pointer-events:none;
    transform:translateY(-40%) scale(.9);
}

.title{
    font-size:42px;
    color:#fff;
    margin-bottom:35px;
    font-weight:800;
}

/* INPUT */
.input-box{
    position:relative;
    width:100%;
    height:55px;
    margin:26px 0;
}

.input-box input,
.input-box select{
    width:100%;
    height:100%;
    background:rgba(5,16,26,.6);
    border:2px solid rgba(0,234,255,.4);
    border-radius:12px;
    color:#fff;
    padding:18px 45px 0 20px;
    outline:none;
}

.input-box label{
    position:absolute;
    left:20px;
    top:16px;
    color:#b0cddb;
    transition:.3s;
    pointer-events:none;
}

.input-box input:focus + label,
.input-box input:not(:placeholder-shown) + label,
.input-box select:focus + label,
.input-box select:valid + label{
    top:-10px;
    left:15px;
    font-size:12px;
    color:#00eaff;
    background:#05101a;
    padding:0 6px;
}

.input-box i{
    position:absolute;
    right:18px;
    top:50%;
    transform:translateY(-50%);
    color:#00eaff;
    font-size:22px;
}

/* BOTONES */
.btn-group{
    display:flex;
    gap:15px;
    margin-top:32px;
}

.btn{
    flex:1;
    height:52px;
    border:none;
    border-radius:12px;
    background:#00eaff;
    color:#05101a;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
    transition:.3s;
}

.btn:hover{
    background:#fff;
    transform:translateY(-3px);
}

/* PANEL DERECHO */
.info-panel{
    position:absolute;
    right:0;
    width:440px;
    height:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    padding:45px;
    text-align:center;
}

.info-panel h2{
    color:#fff;
    font-size:38px;
    margin-bottom:15px;
}

.info-panel p{
    color:#b0cddb;
    line-height:1.8;
}

.gym-icon{
    font-size:130px;
    color:#00eaff;
    margin-bottom:20px;
}

/* QR */
#qr{
    margin:15px 0;
    padding:15px;
    background:#fff;
    border-radius:15px;
    display:none;
}

.factura{
    margin-top:10px;
    padding:20px;
    border:1px dashed rgba(0,234,255,.4);
    border-radius:12px;
    width:100%;
    max-width:300px;
    color:#fff;
    background:rgba(11,28,42,.6);
    display:none;
}

.factura h3{
    color:#00eaff;
    margin-bottom:15px;
}

.detalle-item{
    display:flex;
    justify-content:space-between;
    margin-bottom:8px;
    font-size:14px;
}

.label{
    color:#8fa0b0;
}

.val{
    font-weight:600;
}

</style>
</head>

<body>

<div class="wrapper">

<!-- NAV -->
<a href="ventas.php" class="nav-btn ventas-btn">
    <i class='bx bx-cart-alt'></i>
    Ventas
</a>

<a href="registro.php" class="nav-btn registro-btn">
    <i class='bx bx-list-ul'></i>
    Registro
</a>

<a href="secion.php" class="nav-btn seciones-btn">
    <i class='bx bx-grid-alt'></i>
    Seciones
</a>

<a onclick="controladorVolver()" class="nav-btn exit-btn">
    <i class='bx bx-exit' id="iconExit"></i>
    <span id="textExit">Exit</span>
</a>

<!-- INSCRIPCIÓN -->
<div class="form-box" id="boxInscripcion">

    <h2 class="title">INSCRIPCIONES</h2>

    <form onsubmit="irAPago(event)">

        <div class="input-box">
            <input type="text" id="ins_nombre" placeholder=" " required>
            <label>Nombre Completo</label>
            <i class='bx bx-user'></i>
        </div>

        <div class="input-box">
            <input type="email" id="ins_correo" placeholder=" " required>
            <label>Correo Electrónico</label>
            <i class='bx bx-envelope'></i>
        </div>

        <div class="input-box">
            <input type="number" id="ins_edad" placeholder=" " required>
            <label>Edad</label>
            <i class='bx bx-calendar'></i>
        </div>

        <div class="input-box">

            <select id="ins_plan" required>
                <option value="" disabled selected hidden></option>
                <option value="Plan Básico - $19.99">Plan Básico</option>
                <option value="Plan Premium - $39.99">Plan Premium</option>
                <option value="Plan PRO - $59.99">Plan PRO</option>
            </select>

            <label>Seleccionar Plan</label>

            <i class='bx bx-dumbbell'></i>

        </div>

        <div class="btn-group">

            <button type="submit" class="btn">
                Inscribirse
            </button>

            <button type="reset" class="btn">
                Limpiar
            </button>

        </div>

    </form>

</div>

<!-- PAGOS -->
<div class="form-box hidden" id="boxPago">

    <h2 class="title">PAGOS</h2>

    <div class="input-box">

        <select id="metodo">

            <option value="efectivo">Efectivo</option>
            <option value="qr">Código QR</option>

        </select>

        <label>Método de Pago</label>

        <i class='bx bx-credit-card'></i>

    </div>

    <div class="btn-group">

        <button type="button" class="btn" onclick="procesarCobro()">
            Generar Pago
        </button>

    </div>

</div>

<!-- PANEL DERECHO -->
<div class="info-panel" id="panelInformacion">

    <i class='bx bx-dumbbell gym-icon'></i>

    <h2>GYM PUMA</h2>

    <p>
        Únete al sistema y mejora tu rendimiento con planes personalizados.
    </p>

</div>

<!-- FACTURA -->
<div class="info-panel hidden" id="panelComprobante">

    <h2 style="font-size:24px;margin-bottom:10px;">
        Comprobante
    </h2>

    <div id="qr"></div>

    <div class="factura" id="factura">

        <h3>FACTURA GYM</h3>

        <div id="detalle"></div>

    </div>

</div>

</div>

<script>

let enPantallaDePago = false;
let planSeleccionado = "";
let precioPlan = "";

/* IR A PAGO */
function irAPago(event){

    event.preventDefault();

    const planCombo = document.getElementById("ins_plan").value;

    if(planCombo === ""){
        alert("Seleccione un plan");
        return;
    }

    planSeleccionado = planCombo.split(" - ")[0];
    precioPlan = planCombo.split(" - ")[1];

    document.getElementById("boxInscripcion").classList.add("hidden");

    document.getElementById("boxPago").classList.remove("hidden");

    document.getElementById("panelInformacion").classList.add("hidden");

    document.getElementById("panelComprobante").classList.remove("hidden");

    document.getElementById("textExit").innerText = "Atrás";

    document.getElementById("iconExit").className = "bx bx-arrow-back";

    enPantallaDePago = true;
}

/* VOLVER */
function controladorVolver(){

    if(enPantallaDePago){

        document.getElementById("boxPago").classList.add("hidden");

        document.getElementById("boxInscripcion").classList.remove("hidden");

        document.getElementById("panelComprobante").classList.add("hidden");

        document.getElementById("panelInformacion").classList.remove("hidden");

        document.getElementById("textExit").innerText = "Exit";

        document.getElementById("iconExit").className = "bx bx-exit";

        document.getElementById("qr").innerHTML = "";

        document.getElementById("qr").style.display = "none";

        document.getElementById("factura").style.display = "none";

        enPantallaDePago = false;

    }else{

        window.location.href = "inicio.php";
    }
}

/* COBRO */
function procesarCobro(){

    const metodo = document.getElementById("metodo").value;

    const nombre = document.getElementById("ins_nombre").value;

    const correo = document.getElementById("ins_correo").value;

    const edad = document.getElementById("ins_edad").value;

    const factura = document.getElementById("factura");

    const detalle = document.getElementById("detalle");

    const qr = document.getElementById("qr");

    qr.innerHTML = "";

    qr.style.display = "none";

    factura.style.display = "block";

    const fechaActual = new Date().toLocaleString();

    let estado = "";

    if(metodo === "qr"){

        estado = "Pagado";

        qr.style.display = "block";

        new QRCode(qr,{
            text:`Gym Puma | ${nombre} | ${planSeleccionado} | ${precioPlan}`,
            width:130,
            height:130
        });

    }else{

        estado = "Pendiente";
    }

    detalle.innerHTML = `

        <div class="detalle-item">
            <span class="label">Cliente:</span>
            <span class="val">${nombre}</span>
        </div>

        <div class="detalle-item">
            <span class="label">Plan:</span>
            <span class="val">${planSeleccionado}</span>
        </div>

        <div class="detalle-item">
            <span class="label">Método:</span>
            <span class="val">${metodo}</span>
        </div>

        <div class="detalle-item">
            <span class="label">Estado:</span>
            <span class="val">${estado}</span>
        </div>

        <div class="detalle-item">
            <span class="label">Total:</span>
            <span class="val">${precioPlan}</span>
        </div>

        <div class="detalle-item">
            <span class="label">Fecha:</span>
            <span class="val">${fechaActual}</span>
        </div>

    `;

    /* MYSQL */
    fetch("guardar_inscripcion.php",{

        method:"POST",

        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },

        body:

        "nombre=" + encodeURIComponent(nombre) +

        "&correo=" + encodeURIComponent(correo) +

        "&edad=" + encodeURIComponent(edad) +

        "&plan=" + encodeURIComponent(planSeleccionado) +

        "&metodo=" + encodeURIComponent(metodo) +

        "&estado=" + encodeURIComponent(estado)

        + "&precio=" + encodeURIComponent(precioPlan.replace("$",""))

    })

    .then(response => response.text())

    .then(data => {

        console.log(data);

        if(data.trim() === "ok"){

            alert("Inscripción guardada");

        }else{

            alert("Error al guardar");
        }

    })

    .catch(error => {

        console.log(error);

        alert("Error conexión MySQL");

    });

}

</script>

</body>
</html>