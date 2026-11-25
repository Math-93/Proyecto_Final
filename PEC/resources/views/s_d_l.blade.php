<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('imagenes/L.jpg') }}">
    <title>STELLAR NATURE:Sopa de Letras: Reforestación</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #000000;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin: 0;
        }

        header {
            text-align: center;
            background-color: rgba(12, 139, 0, 0.555);
            height: 100px;
            width: 100%;
            margin-bottom: 30px;
            box-sizing: border-box;
        }

        h1 {
            color: #67e46d;
            margin-bottom: 5px;
        }

        p {
            margin-top: 0;
            margin-bottom: 20px;
            color: #ffffff;
        }

        button{
            background-color: rgba(12, 139, 0, 0.555);
            text-align: center;
            color: black;
            cursor: pointer;
        }

        /* Ocultar TODOS los checkboxes para que no se vean los cuadritos [-] */
        input[type="checkbox"] {
            display: none;
        }

        .juego {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            align-items: flex-start;
        }

        /* Cuadrícula exacta de 15x15 */
        .tablero {
            display: grid;
            grid-template-columns: repeat(15, 36px);
            grid-template-rows: repeat(15, 36px);
            gap: 4px;
            background-color: #2e7d32;
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            user-select: none;
        }

        .tablero label {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #9e9e9e;
            color: #000000;
            font-weight: bold;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        .tablero label:hover {
            background-color: #e8f5e9;
            transform: scale(1.05);
        }

        /* Panel lateral con las palabras */
        .lista {
            background-color: #c2c2c2;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            min-width: 180px;
        }

        .lista h3 {
            margin-top: 0;
            color: #004704;
            border-bottom: 2px solid #e8f5e9;
            padding-bottom: 8px;
        }

        .lista ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .lista li {
            padding: 6px 0;
            font-size: 16px;
            letter-spacing: 1px;
        }

        /* ================= COLOR AMARILLO AL HACER CLIC ================= */
        #r1:checked~.juego .tablero label[for="r1"],
        #a1:checked~.juego .tablero label[for="a1"],
        #i1:checked~.juego .tablero label[for="i1"],
        #z1:checked~.juego .tablero label[for="z1"],

        #a2:checked~.juego .tablero label[for="a2"],
        #r2:checked~.juego .tablero label[for="r2"],
        #b1:checked~.juego .tablero label[for="b1"],
        #o1:checked~.juego .tablero label[for="o1"],
        #l1:checked~.juego .tablero label[for="l1"],

        #b2:checked~.juego .tablero label[for="b2"],
        #r3:checked~.juego .tablero label[for="r3"],
        #o2:checked~.juego .tablero label[for="o2"],
        #t1:checked~.juego .tablero label[for="t1"],
        #e1:checked~.juego .tablero label[for="e1"],

        #b3:checked~.juego .tablero label[for="b3"],
        #o3:checked~.juego .tablero label[for="o3"],
        #s1:checked~.juego .tablero label[for="s1"],
        #q1:checked~.juego .tablero label[for="q1"],
        #u1:checked~.juego .tablero label[for="u1"],
        #e2:checked~.juego .tablero label[for="e2"],

        #t2:checked~.juego .tablero label[for="t2"],
        #i2:checked~.juego .tablero label[for="i2"],
        #e3:checked~.juego .tablero label[for="e3"],
        #r4:checked~.juego .tablero label[for="r4"],
        #r5:checked~.juego .tablero label[for="r5"],
        #a3:checked~.juego .tablero label[for="a3"],

        #v1:checked~.juego .tablero label[for="v1"],
        #i3:checked~.juego .tablero label[for="i3"],
        #v2:checked~.juego .tablero label[for="v2"],
        #e4:checked~.juego .tablero label[for="e4"],
        #r6:checked~.juego .tablero label[for="r6"],
        #o4:checked~.juego .tablero label[for="o4"],

        #s2:checked~.juego .tablero label[for="s2"],
        #e5:checked~.juego .tablero label[for="e5"],
        #m1:checked~.juego .tablero label[for="m1"],
        #i4:checked~.juego .tablero label[for="i4"],
        #l2:checked~.juego .tablero label[for="l2"],
        #l3:checked~.juego .tablero label[for="l3"],
        #a4:checked~.juego .tablero label[for="a4"],

        #o5:checked~.juego .tablero label[for="o5"],
        #x1:checked~.juego .tablero label[for="x1"],
        #i5:checked~.juego .tablero label[for="i5"],
        #g1:checked~.juego .tablero label[for="g1"],
        #e6:checked~.juego .tablero label[for="e6"],
        #n1:checked~.juego .tablero label[for="n1"],
        #o7:checked~.juego .tablero label[for="o7"],

        #p1:checked~.juego .tablero label[for="p1"],
        #l4:checked~.juego .tablero label[for="l4"],
        #a5:checked~.juego .tablero label[for="a5"],
        #n2:checked~.juego .tablero label[for="n2"],
        #t3:checked~.juego .tablero label[for="t3"],
        #a6:checked~.juego .tablero label[for="a6"],
        #r7:checked~.juego .tablero label[for="r7"],

        #e7:checked~.juego .tablero label[for="e7"],
        #c1:checked~.juego .tablero label[for="c1"],
        #o6:checked~.juego .tablero label[for="o6"],
        #s3:checked~.juego .tablero label[for="s3"],
        #i6:checked~.juego .tablero label[for="i6"],
        #s4:checked~.juego .tablero label[for="s4"],
        #t4:checked~.juego .tablero label[for="t4"],
        #e8:checked~.juego .tablero label[for="e8"],
        #m2:checked~.juego .tablero label[for="m2"],
        #a7:checked~.juego .tablero label[for="a7"],
        .falsa:checked+label {
            background-color: #ffeb3b;
        }

        /* ================= COLOR VERDE AL COMPLETAR PALABRA ================= */
        /* 1. RAÍZ */
        #r1:checked~#a1:checked~#i1:checked~#z1:checked~.juego .tablero label[for="r1"],
        #r1:checked~#a1:checked~#i1:checked~#z1:checked~.juego .tablero label[for="a1"],
        #r1:checked~#a1:checked~#i1:checked~#z1:checked~.juego .tablero label[for="i1"],
        #r1:checked~#a1:checked~#i1:checked~#z1:checked~.juego .tablero label[for="z1"] {
            background-color: #04AA6D;
            color: white;
        }

        #r1:checked~#a1:checked~#i1:checked~#z1:checked~.juego .lista .palabra-raiz {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 2. ÁRBOL */
        #a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~.juego .tablero label[for="a2"],
        #a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~.juego .tablero label[for="r2"],
        #a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~.juego .tablero label[for="b1"],
        #a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~.juego .tablero label[for="o1"],
        #a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~.juego .tablero label[for="l1"] {
            background-color: #04AA6D;
            color: white;
        }

        #a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~.juego .lista .palabra-arbol {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 3. BROTE */
        #b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~.juego .tablero label[for="b2"],
        #b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~.juego .tablero label[for="r3"],
        #b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~.juego .tablero label[for="o2"],
        #b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~.juego .tablero label[for="t1"],
        #b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~.juego .tablero label[for="e1"] {
            background-color: #04AA6D;
            color: white;
        }

        #b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~.juego .lista .palabra-brote {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 4. BOSQUE */
        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .tablero label[for="b3"],
        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .tablero label[for="o3"],
        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .tablero label[for="s1"],
        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .tablero label[for="q1"],
        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .tablero label[for="u1"],
        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .tablero label[for="e2"] {
            background-color: #04AA6D;
            color: white;
        }

        #b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~.juego .lista .palabra-bosque {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 5. TIERRA */
        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .tablero label[for="t2"],
        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .tablero label[for="i2"],
        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .tablero label[for="e3"],
        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .tablero label[for="r4"],
        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .tablero label[for="r5"],
        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .tablero label[for="a3"] {
            background-color: #04AA6D;
            color: white;
        }

        #t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~.juego .lista .palabra-tierra {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 6. VIVERO */
        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .tablero label[for="v1"],
        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .tablero label[for="i3"],
        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .tablero label[for="v2"],
        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .tablero label[for="e4"],
        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .tablero label[for="r6"],
        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .tablero label[for="o4"] {
            background-color: #04AA6D;
            color: white;
        }

        #v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~.juego .lista .palabra-vivero {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 7. SEMILLA */
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="s2"],
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="e5"],
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="m1"],
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="i4"],
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="l2"],
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="l3"],
        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .tablero label[for="a4"] {
            background-color: #04AA6D;
            color: white;
        }

        #s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~.juego .lista .palabra-semilla {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 8. OXÍGENO */
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="o5"],
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="x1"],
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="i5"],
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="g1"],
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="e6"],
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="n1"],
        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .tablero label[for="o7"] {
            background-color: #04AA6D;
            color: white;
        }

        #o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~.juego .lista .palabra-oxigeno {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 9. PLANTAR */
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="p1"],
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="l4"],
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="a5"],
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="n2"],
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="t3"],
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="a6"],
        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .tablero label[for="r7"] {
            background-color: #04AA6D;
            color: white;
        }

        #p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~.juego .lista .palabra-plantar {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* 10. ECOSISTEMA */
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="e7"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="c1"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="o6"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="s3"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="i6"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="s4"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="t4"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="e8"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="m2"],
        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .tablero label[for="a7"] {
            background-color: #04AA6D;
            color: white;
        }

        #e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.juego .lista .palabra-ecosistema {
            text-decoration: line-through;
            color: #04AA6D;
            font-weight: bold;
        }

        /* ================= MENSAJE DE VICTORIA ================= */
        .victoria {
            display: none;
            margin-top: 25px;
            padding: 15px 30px;
            background-color: #007a0a;
            color: white;
            font-size: 20px;
            font-weight: bold;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        /* Se activa únicamente cuando los 63 checkboxes correctos están marcados */
        #r1:checked~#a1:checked~#i1:checked~#z1:checked~#a2:checked~#r2:checked~#b1:checked~#o1:checked~#l1:checked~#b2:checked~#r3:checked~#o2:checked~#t1:checked~#e1:checked~#b3:checked~#o3:checked~#s1:checked~#q1:checked~#u1:checked~#e2:checked~#t2:checked~#i2:checked~#e3:checked~#r4:checked~#r5:checked~#a3:checked~#v1:checked~#i3:checked~#v2:checked~#e4:checked~#r6:checked~#o4:checked~#s2:checked~#e5:checked~#m1:checked~#i4:checked~#l2:checked~#l3:checked~#a4:checked~#o5:checked~#x1:checked~#i5:checked~#g1:checked~#e6:checked~#n1:checked~#o7:checked~#p1:checked~#l4:checked~#a5:checked~#n2:checked~#t3:checked~#a6:checked~#r7:checked~#e7:checked~#c1:checked~#o6:checked~#s3:checked~#i6:checked~#s4:checked~#t4:checked~#e8:checked~#m2:checked~#a7:checked~.victoria {
            display: block;
        }
    </style>
</head>
<header>
    <h1>SOPA DE LETRAS</h1>
    @include('partials.navbar')
</header>

<body>
    <h1>Sopa de Letras: Reforestación</h1>
    <p>Haz clic en cada letra para encontrar las 10 palabras escondidas.</p>

    <!-- Interruptores invisibles (DEBEN ir antes de .juego) -->
    <input type="checkbox" id="r1"><input type="checkbox" id="a1"><input type="checkbox" id="i1"><input type="checkbox"
        id="z1">
    <input type="checkbox" id="a2"><input type="checkbox" id="r2"><input type="checkbox" id="b1"><input type="checkbox"
        id="o1"><input type="checkbox" id="l1">
    <input type="checkbox" id="b2"><input type="checkbox" id="r3"><input type="checkbox" id="o2"><input type="checkbox"
        id="t1"><input type="checkbox" id="e1">
    <input type="checkbox" id="b3"><input type="checkbox" id="o3"><input type="checkbox" id="s1"><input type="checkbox"
        id="q1"><input type="checkbox" id="u1"><input type="checkbox" id="e2">
    <input type="checkbox" id="t2"><input type="checkbox" id="i2"><input type="checkbox" id="e3"><input type="checkbox"
        id="r4"><input type="checkbox" id="r5"><input type="checkbox" id="a3">
    <input type="checkbox" id="v1"><input type="checkbox" id="i3"><input type="checkbox" id="v2"><input type="checkbox"
        id="e4"><input type="checkbox" id="r6"><input type="checkbox" id="o4">
    <input type="checkbox" id="s2"><input type="checkbox" id="e5"><input type="checkbox" id="m1"><input type="checkbox"
        id="i4"><input type="checkbox" id="l2"><input type="checkbox" id="l3"><input type="checkbox" id="a4">
    <input type="checkbox" id="o5"><input type="checkbox" id="x1"><input type="checkbox" id="i5"><input type="checkbox"
        id="g1"><input type="checkbox" id="e6"><input type="checkbox" id="n1"><input type="checkbox" id="o7">
    <input type="checkbox" id="p1"><input type="checkbox" id="l4"><input type="checkbox" id="a5"><input type="checkbox"
        id="n2"><input type="checkbox" id="t3"><input type="checkbox" id="a6"><input type="checkbox" id="r7">
    <input type="checkbox" id="e7"><input type="checkbox" id="c1"><input type="checkbox" id="o6"><input type="checkbox"
        id="s3"><input type="checkbox" id="i6"><input type="checkbox" id="s4"><input type="checkbox" id="t4"><input
        type="checkbox" id="e8"><input type="checkbox" id="m2"><input type="checkbox" id="a7">

    <div class="juego">
        <div class="tablero">
            <!-- Fila 1 -->
            <input type="checkbox" id="f1" class="falsa"><label for="f1">Ñ</label>
            <input type="checkbox" id="f2" class="falsa"><label for="f2">B</label>
            <input type="checkbox" id="f3" class="falsa"><label for="f3">S</label>
            <input type="checkbox" id="f4" class="falsa"><label for="f4">D</label>
            <input type="checkbox" id="f5" class="falsa"><label for="f5">V</label>
            <input type="checkbox" id="f6" class="falsa"><label for="f6">M</label>
            <input type="checkbox" id="f7" class="falsa"><label for="f7">G</label>
            <input type="checkbox" id="f8" class="falsa"><label for="f8">I</label>
            <label for="r1">R</label>
            <input type="checkbox" id="f9" class="falsa"><label for="f9">L</label>
            <input type="checkbox" id="f10" class="falsa"><label for="f10">W</label>
            <input type="checkbox" id="f11" class="falsa"><label for="f11">O</label>
            <input type="checkbox" id="f12" class="falsa"><label for="f12">Z</label>
            <input type="checkbox" id="f13" class="falsa"><label for="f13">R</label>
            <input type="checkbox" id="f14" class="falsa"><label for="f14">F</label>

            <!-- Fila 2 -->
            <input type="checkbox" id="f15" class="falsa"><label for="f15">V</label>
            <input type="checkbox" id="f16" class="falsa"><label for="f16">U</label>
            <label for="r7">R</label>
            <input type="checkbox" id="f17" class="falsa"><label for="f17">G</label>
            <input type="checkbox" id="f18" class="falsa"><label for="f18">X</label>
            <input type="checkbox" id="f19" class="falsa"><label for="f19">B</label>
            <input type="checkbox" id="f20" class="falsa"><label for="f20">Y</label>
            <input type="checkbox" id="f21" class="falsa"><label for="f21">U</label>
            <label for="a1">A</label>
            <input type="checkbox" id="f22" class="falsa"><label for="f22">F</label>
            <input type="checkbox" id="f23" class="falsa"><label for="f23">F</label>
            <input type="checkbox" id="f24" class="falsa"><label for="f24">K</label>
            <input type="checkbox" id="f25" class="falsa"><label for="f25">P</label>
            <input type="checkbox" id="f26" class="falsa"><label for="f26">I</label>
            <input type="checkbox" id="f27" class="falsa"><label for="f27">D</label>

            <!-- Fila 3 -->
            <input type="checkbox" id="f28" class="falsa"><label for="f28">S</label>
            <input type="checkbox" id="f29" class="falsa"><label for="f29">Ñ</label>
            <input type="checkbox" id="f30" class="falsa"><label for="f30">U</label>
            <label for="a6">A</label>
            <input type="checkbox" id="f31" class="falsa"><label for="f31">F</label>
            <input type="checkbox" id="f32" class="falsa"><label for="f32">A</label>
            <input type="checkbox" id="f33" class="falsa"><label for="f33">O</label>
            <input type="checkbox" id="f34" class="falsa"><label for="f34">U</label>
            <label for="i1">I</label>
            <input type="checkbox" id="f35" class="falsa"><label for="f35">N</label>
            <input type="checkbox" id="f36" class="falsa"><label for="f36">R</label>
            <input type="checkbox" id="f37" class="falsa"><label for="f37">P</label>
            <input type="checkbox" id="f38" class="falsa"><label for="f38">J</label>
            <input type="checkbox" id="f39" class="falsa"><label for="f39">T</label>
            <input type="checkbox" id="f40" class="falsa"><label for="f40">L</label>

            <!-- Fila 4 -->
            <input type="checkbox" id="f41" class="falsa"><label for="f41">M</label>
            <input type="checkbox" id="f42" class="falsa"><label for="f42">Z</label>
            <input type="checkbox" id="f43" class="falsa"><label for="f43">U</label>
            <input type="checkbox" id="f44" class="falsa"><label for="f44">I</label>
            <label for="t3">T</label>
            <input type="checkbox" id="f45" class="falsa"><label for="f45">E</label>
            <input type="checkbox" id="f46" class="falsa"><label for="f46">Q</label>
            <input type="checkbox" id="f47" class="falsa"><label for="f47">V</label>
            <label for="z1">Z</label>
            <label for="e2">E</label>
            <label for="u1">U</label>
            <label for="q1">Q</label>
            <label for="s1">S</label>
            <label for="o3">O</label>
            <label for="b3">B</label>

            <!-- Fila 5 -->
            <input type="checkbox" id="f48" class="falsa"><label for="f48">A</label>
            <label for="s2">S</label>
            <input type="checkbox" id="f49" class="falsa"><label for="f49">Ñ</label>
            <input type="checkbox" id="f50" class="falsa"><label for="f50">W</label>
            <input type="checkbox" id="f51" class="falsa"><label for="f51">C</label>
            <label for="n2">N</label>
            <input type="checkbox" id="f52" class="falsa"><label for="f52">K</label>
            <input type="checkbox" id="f53" class="falsa"><label for="f53">W</label>
            <input type="checkbox" id="f54" class="falsa"><label for="f54">B</label>
            <input type="checkbox" id="f55" class="falsa"><label for="f55">Q</label>
            <input type="checkbox" id="f56" class="falsa"><label for="f56">I</label>
            <input type="checkbox" id="f57" class="falsa"><label for="f57">E</label>
            <input type="checkbox" id="f58" class="falsa"><label for="f58">H</label>
            <input type="checkbox" id="f59" class="falsa"><label for="f59">X</label>
            <input type="checkbox" id="f60" class="falsa"><label for="f60">O</label>

            <!-- Fila 6 -->
            <input type="checkbox" id="f61" class="falsa"><label for="f61">L</label>
            <label for="e5">E</label>
            <input type="checkbox" id="f62" class="falsa"><label for="f62">S</label>
            <input type="checkbox" id="f63" class="falsa"><label for="f63">J</label>
            <input type="checkbox" id="f64" class="falsa"><label for="f64">U</label>
            <input type="checkbox" id="f65" class="falsa"><label for="f65">L</label>
            <label for="a5">A</label>
            <input type="checkbox" id="f66" class="falsa"><label for="f66">R</label>
            <input type="checkbox" id="f67" class="falsa"><label for="f67">T</label>
            <input type="checkbox" id="f68" class="falsa"><label for="f68">S</label>
            <input type="checkbox" id="f69" class="falsa"><label for="f69">E</label>
            <input type="checkbox" id="f70" class="falsa"><label for="f70">V</label>
            <input type="checkbox" id="f71" class="falsa"><label for="f71">J</label>
            <label for="l1">L</label>
            <input type="checkbox" id="f72" class="falsa"><label for="f72">M</label>

            <!-- Fila 7 -->
            <input type="checkbox" id="f73" class="falsa"><label for="f73">W</label>
            <label for="m1">M</label>
            <input type="checkbox" id="f74" class="falsa"><label for="f74">N</label>
            <input type="checkbox" id="f75" class="falsa"><label for="f75">Z</label>
            <input type="checkbox" id="f76" class="falsa"><label for="f76">T</label>
            <input type="checkbox" id="f77" class="falsa"><label for="f77">C</label>
            <input type="checkbox" id="f78" class="falsa"><label for="f78">A</label>
            <label for="l4">L</label>
            <input type="checkbox" id="f79" class="falsa"><label for="f79">S</label>
            <input type="checkbox" id="f80" class="falsa"><label for="f80">G</label>
            <input type="checkbox" id="f81" class="falsa"><label for="f81">V</label>
            <input type="checkbox" id="f82" class="falsa"><label for="f82">K</label>
            <input type="checkbox" id="f83" class="falsa"><label for="f83">F</label>
            <label for="o1">O</label>
            <input type="checkbox" id="f84" class="falsa"><label for="f84">H</label>

            <!-- Fila 8 -->
            <input type="checkbox" id="f85" class="falsa"><label for="f85">H</label>
            <label for="i4">I</label>
            <input type="checkbox" id="f86" class="falsa"><label for="f86">T</label>
            <input type="checkbox" id="f87" class="falsa"><label for="f87">Ñ</label>
            <input type="checkbox" id="f88" class="falsa"><label for="f88">M</label>
            <input type="checkbox" id="f89" class="falsa"><label for="f89">V</label>
            <input type="checkbox" id="f90" class="falsa"><label for="f90">U</label>
            <input type="checkbox" id="f91" class="falsa"><label for="f91">R</label>
            <label for="p1">P</label>
            <input type="checkbox" id="f92" class="falsa"><label for="f92">N</label>
            <input type="checkbox" id="f93" class="falsa"><label for="f93">B</label>
            <input type="checkbox" id="f94" class="falsa"><label for="f94">M</label>
            <input type="checkbox" id="f95" class="falsa"><label for="f95">V</label>
            <label for="b1">B</label>
            <input type="checkbox" id="f96" class="falsa"><label for="f96">R</label>

            <!-- Fila 9 -->
            <input type="checkbox" id="f97" class="falsa"><label for="f97">N</label>
            <label for="l2">L</label>
            <label for="a3">A</label>
            <input type="checkbox" id="f98" class="falsa"><label for="f98">X</label>
            <input type="checkbox" id="f99" class="falsa"><label for="f99">U</label>
            <input type="checkbox" id="f100" class="falsa"><label for="f100">V</label>
            <label for="b2">B</label>
            <label for="r3">R</label>
            <label for="o2">O</label>
            <label for="t1">T</label>
            <label for="e1">E</label>
            <input type="checkbox" id="f101" class="falsa"><label for="f101">B</label>
            <input type="checkbox" id="f102" class="falsa"><label for="f102">F</label>
            <label for="r2">R</label>
            <input type="checkbox" id="f103" class="falsa"><label for="f103">Ñ</label>

            <!-- Fila 10 -->
            <input type="checkbox" id="f104" class="falsa"><label for="f104">C</label>
            <label for="l3">L</label>
            <label for="r5">R</label>
            <label for="a7">A</label>
            <label for="m2">M</label>
            <label for="e8">E</label>
            <label for="t4">T</label>
            <label for="s4">S</label>
            <label for="i6">I</label>
            <label for="s3">S</label>
            <label for="o6">O</label>
            <label for="c1">C</label>
            <label for="e7">E</label>
            <label for="a2">A</label>
            <input type="checkbox" id="f105" class="falsa"><label for="f105">I</label>

            <!-- Fila 11 -->
            <input type="checkbox" id="f106" class="falsa"><label for="f106">V</label>
            <label for="a4">A</label>
            <label for="r4">R</label>
            <input type="checkbox" id="f107" class="falsa"><label for="f107">F</label>
            <input type="checkbox" id="f108" class="falsa"><label for="f108">Ñ</label>
            <input type="checkbox" id="f109" class="falsa"><label for="f109">P</label>
            <input type="checkbox" id="f110" class="falsa"><label for="f110">O</label>
            <label for="o4">O</label>
            <label for="r6">R</label>
            <label for="e4">E</label>
            <label for="v2">V</label>
            <label for="i3">I</label>
            <label for="v1">V</label>
            <input type="checkbox" id="f111" class="falsa"><label for="f111">Q</label>
            <input type="checkbox" id="f112" class="falsa"><label for="f112">S</label>

            <!-- Fila 12 -->
            <input type="checkbox" id="f113" class="falsa"><label for="f113">X</label>
            <input type="checkbox" id="f114" class="falsa"><label for="f114">A</label>
            <label for="e3">E</label>
            <input type="checkbox" id="f115" class="falsa"><label for="f115">B</label>
            <input type="checkbox" id="f116" class="falsa"><label for="f116">O</label>
            <input type="checkbox" id="f117" class="falsa"><label for="f117">K</label>
            <input type="checkbox" id="f118" class="falsa"><label for="f118">J</label>
            <input type="checkbox" id="f119" class="falsa"><label for="f119">Z</label>
            <input type="checkbox" id="f120" class="falsa"><label for="f120">Ñ</label>
            <input type="checkbox" id="f121" class="falsa"><label for="f121">B</label>
            <input type="checkbox" id="f122" class="falsa"><label for="f122">Y</label>
            <input type="checkbox" id="f123" class="falsa"><label for="f123">Z</label>
            <input type="checkbox" id="f124" class="falsa"><label for="f124">Y</label>
            <input type="checkbox" id="f125" class="falsa"><label for="f125">N</label>
            <input type="checkbox" id="f126" class="falsa"><label for="f126">G</label>

            <!-- Fila 13 -->
            <input type="checkbox" id="f127" class="falsa"><label for="f127">Q</label>
            <input type="checkbox" id="f128" class="falsa"><label for="f128">T</label>
            <label for="i2">I</label>
            <input type="checkbox" id="f129" class="falsa"><label for="f129">C</label>
            <input type="checkbox" id="f130" class="falsa"><label for="f130">Z</label>
            <input type="checkbox" id="f131" class="falsa"><label for="f131">W</label>
            <input type="checkbox" id="f132" class="falsa"><label for="f132">E</label>
            <input type="checkbox" id="f133" class="falsa"><label for="f133">A</label>
            <input type="checkbox" id="f134" class="falsa"><label for="f134">M</label>
            <input type="checkbox" id="f135" class="falsa"><label for="f135">U</label>
            <input type="checkbox" id="f136" class="falsa"><label for="f136">N</label>
            <input type="checkbox" id="f137" class="falsa"><label for="f137">K</label>
            <input type="checkbox" id="f138" class="falsa"><label for="f138">A</label>
            <input type="checkbox" id="f139" class="falsa"><label for="f139">G</label>
            <input type="checkbox" id="f140" class="falsa"><label for="f140">A</label>

            <!-- Fila 14 -->
            <input type="checkbox" id="f141" class="falsa"><label for="f141">V</label>
            <input type="checkbox" id="f142" class="falsa"><label for="f142">X</label>
            <label for="t2">T</label>
            <input type="checkbox" id="f143" class="falsa"><label for="f143">A</label>
            <input type="checkbox" id="f144" class="falsa"><label for="f144">Z</label>
            <input type="checkbox" id="f145" class="falsa"><label for="f145">U</label>
            <input type="checkbox" id="f146" class="falsa"><label for="f146">P</label>
            <input type="checkbox" id="f147" class="falsa"><label for="f147">S</label>
            <input type="checkbox" id="f148" class="falsa"><label for="f148">D</label>
            <input type="checkbox" id="f149" class="falsa"><label for="f149">G</label>
            <input type="checkbox" id="f150" class="falsa"><label for="f150">D</label>
            <input type="checkbox" id="f151" class="falsa"><label for="f151">S</label>
            <input type="checkbox" id="f152" class="falsa"><label for="f152">T</label>
            <input type="checkbox" id="f153" class="falsa"><label for="f153">G</label>
            <input type="checkbox" id="f154" class="falsa"><label for="f154">J</label>

            <!-- Fila 15 -->
            <input type="checkbox" id="f155" class="falsa"><label for="f155">I</label>
            <input type="checkbox" id="f156" class="falsa"><label for="f156">V</label>
            <input type="checkbox" id="f157" class="falsa"><label for="f157">F</label>
            <input type="checkbox" id="f158" class="falsa"><label for="f158">D</label>
            <input type="checkbox" id="f159" class="falsa"><label for="f159">O</label>
            <input type="checkbox" id="f160" class="falsa"><label for="f160">M</label>
            <input type="checkbox" id="f161" class="falsa"><label for="f161">T</label>
            <label for="o7">O</label>
            <label for="n1">N</label>
            <label for="e6">E</label>
            <label for="g1">G</label>
            <label for="i5">I</label>
            <label for="x1">X</label>
            <label for="o5">O</label>
            <input type="checkbox" id="f162" class="falsa"><label for="f162">C</label>
        </div>

        <div class="lista">
            <h3>Palabras a buscar:</h3>
            <ul>
                <li class="palabra-raiz">RAÍZ</li>
                <li class="palabra-arbol">ÁRBOL</li>
                <li class="palabra-brote">BROTE</li>
                <li class="palabra-bosque">BOSQUE</li>
                <li class="palabra-tierra">TIERRA</li>
                <li class="palabra-vivero">VIVERO</li>
                <li class="palabra-semilla">SEMILLA</li>
                <li class="palabra-oxigeno">OXÍGENO</li>
                <li class="palabra-plantar">PLANTAR</li>
                <li class="palabra-ecosistema">ECOSISTEMA</li>
            </ul>
        </div>
    </div>
    <div class="victoria">
        🎉 ¡Felicidades! Encontraste las 10 palabras de reforestación. 🌱
        <a href="https://www.youtube.com/watch?v=GBIIQ0kP15E">
            <button><h2>Da clic para ir al siguiente juego</h2></button>
        </a>
    </div>

</body>

</html>