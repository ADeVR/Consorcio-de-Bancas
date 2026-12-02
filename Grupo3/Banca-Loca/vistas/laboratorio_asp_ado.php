
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laboratorio ASP / ADO | Banca Loca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --verde: #198754;
            --verde-oscuro: #146c43;
            --fondo: #f8f9fa;
            --texto: #343a40;
            --gris: #6c757d;
        }

        body {
            background: var(--fondo);
            color: var(--texto);
            font-family: Arial, sans-serif;
            font-size: 15px;
            line-height: 1.7;
        }

        .topbar {
            background: var(--verde-oscuro);
            color: white;
            padding: 20px 0;
        }

        .topbar h1 {
            font-size: 1.45rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .topbar p {
            font-size: .9rem;
            color: #e6f3eb;
        }

        .main-container {
            max-width: 1050px;
            margin: 30px auto;
            padding: 0 18px;
        }

        .presentacion {
            background: white;
            padding: 28px;
            border-left: 4px solid var(--verde);
            margin-bottom: 25px;
        }

        .presentacion h2 {
            font-size: 1.45rem;
            font-weight: 600;
        }

        .presentacion p {
            color: #555;
        }

        .nav-lab {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .nav-lab a {
            text-decoration: none;
            color: var(--verde-oscuro);
            background: white;
            border: 1px solid #dee2e6;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: .84rem;
        }

        .nav-lab a:hover {
            background: #e9f5ee;
        }

        section {
            background: white;
            padding: 25px;
            margin-bottom: 22px;
            border: 1px solid #e5e5e5;
            border-radius: 5px;
            scroll-margin-top: 15px;
        }

        .section-title {
            color: var(--verde-oscuro);
            font-size: 1.2rem;
            font-weight: 600;
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        h5 {
            font-size: 1rem;
            font-weight: 600;
            margin-top: 22px;
        }

        p {
            margin-bottom: 13px;
        }

        ul, ol {
            padding-left: 25px;
        }

        li {
            margin-bottom: 5px;
        }

        .concepto {
            padding: 15px;
            border-left: 3px solid var(--verde);
            background: #f8faf9;
            height: 100%;
        }

        .concepto h5 {
            color: var(--verde-oscuro);
            margin-top: 0;
        }

        .code-block {
            background: #252c2a;
            color: #d9f3e4;
            padding: 18px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: .85rem;
            line-height: 1.7;
            margin: 12px 0;
        }

        .code-block code {
            color: inherit;
            white-space: pre;
        }

        .architecture {
            background: #f8faf9;
            border: 1px solid #e0e8e2;
            padding: 18px;
            max-width: 550px;
            margin: 20px auto;
            text-align: center;
        }

        .architecture .step {
            background: white;
            border: 1px solid #dce5de;
            padding: 11px;
            border-radius: 4px;
            font-weight: 600;
        }

        .architecture .arrow {
            color: var(--verde);
            font-size: 1.3rem;
        }

        .info-box {
            background: #fff9e9;
            border-left: 3px solid #e5a000;
            padding: 13px 16px;
            margin-top: 15px;
            font-size: .9rem;
        }

        .table {
            font-size: .9rem;
        }

        .table thead th {
            background: #eaf4ed;
            color: var(--verde-oscuro);
        }

        .table td, .table th {
            padding: 10px;
        }

        .btn-verde {
            background: var(--verde);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 9px 16px;
        }

        .btn-verde:hover {
            background: var(--verde-oscuro);
            color: white;
        }

        .conclusion {
            background: #f5faf6;
            border-left: 4px solid var(--verde);
        }

        .footer {
            text-align: center;
            padding: 22px;
            color: var(--gris);
            font-size: .85rem;
        }

        @media(max-width: 768px) {
            .presentacion, section {
                padding: 18px;
            }

            .topbar h1 {
                font-size: 1.2rem;
            }

            .nav-lab a {
                font-size: .8rem;
            }
        }

        @media print {
            body {
                background: white;
            }

            .nav-lab,
            .btn-verde,
            .topbar a {
                display: none !important;
            }

            section, .presentacion {
                border: 1px solid #ddd;
                break-inside: avoid;
            }

            .code-block {
                background: #eee !important;
                color: #222 !important;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>
                    <i class="bi bi-code-slash me-2"></i>
                    Laboratorio ASP / ADO
                </h1>
                <p class="mb-0">Práctica de programación y bases de datos</p>
            </div>

            <a href="python_dashboard.php" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left me-2"></i>
                Volver al dashboard
            </a>
        </div>
    </div>
</header>

<main class="main-container">

    <!-- PRESENTACIÓN -->

    <div class="presentacion">
        <small class="text-success fw-bold">LABORATORIO ACADÉMICO</small>

        <h2 class="mt-2">Programación ASP y acceso a datos mediante ADO</h2>

        <p class="mt-3">
            En este laboratorio vamos a conocer dos tecnologías utilizadas
            en el desarrollo de aplicaciones web: ASP y ADO.
            También veremos cómo funcionan y cómo se pueden utilizar
            para trabajar con bases de datos.
        </p>

        <p class="mb-0">
            Para relacionar los conceptos con un ejemplo práctico,
            utilizaremos el sistema Banca Loca, tomando como referencia
            sus módulos de usuarios, ventas, tickets, sorteos,
            pagos y reportes.
        </p>
    </div>

    <!-- NAVEGACIÓN -->

    <nav class="nav-lab">
        <a href="#introduccion">Introducción</a>
        <a href="#asp">ASP</a>
        <a href="#ado">ADO</a>
        <a href="#arquitectura">Arquitectura</a>
        <a href="#codigo">Ejemplos</a>
        <a href="#banca">Banca Loca</a>
        <a href="#comparacion">Comparación</a>
        <a href="#ventajas">Ventajas</a>
        <a href="#conclusion">Conclusión</a>
    </nav>

    <!-- 1. INTRODUCCIÓN -->

    <section id="introduccion">

        <h3 class="section-title">1. Introducción</h3>

        <p>
            Las aplicaciones web necesitan tecnologías que permitan
            procesar información, comunicarse con servidores y consultar
            bases de datos.
        </p>

        <p>
            ASP y ADO son tecnologías utilizadas tradicionalmente en
            aplicaciones web desarrolladas bajo el entorno Microsoft.
            ASP permite generar contenido dinámico desde el servidor,
            mientras que ADO facilita la conexión y manipulación de datos.
        </p>

        <div class="row g-3 mt-3">

            <div class="col-md-6">
                <div class="concepto">
                    <h5><i class="bi bi-window me-2"></i>ASP</h5>
                    <p class="mb-0">
                        Tecnología de servidor utilizada para crear
                        páginas web dinámicas mediante código ejecutado
                        en el servidor.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="concepto">
                    <h5><i class="bi bi-database me-2"></i>ADO</h5>
                    <p class="mb-0">
                        Tecnología que permite conectarse a diferentes
                        fuentes de datos, ejecutar consultas y recuperar
                        información.
                    </p>
                </div>
            </div>

        </div>

    </section>

    <!-- 2. ASP -->

    <section id="asp">

        <h3 class="section-title">2. ¿Qué es ASP?</h3>

        <p>
            ASP significa <strong>Active Server Pages</strong>.
            Es una tecnología de Microsoft que permite crear páginas
            web dinámicas procesadas directamente en el servidor.
        </p>

        <h5>Características principales</h5>

        <ul>
            <li>Procesamiento de instrucciones en el servidor.</li>
            <li>Generación dinámica de contenido HTML.</li>
            <li>Integración con bases de datos.</li>
            <li>Uso de lenguajes como VBScript y JScript.</li>
            <li>Posibilidad de administrar sesiones de usuarios.</li>
        </ul>

        <h5>Ejemplo de ASP clásico</h5>

        <div class="code-block"><code>&lt;%
Response.Write("Bienvenido al sistema Banca Loca")
Response.Write("&lt;br&gt;")
Response.Write("Laboratorio de ASP y ADO")
%&gt;</code></div>

        <p class="text-secondary">
            En este ejemplo se utilizan instrucciones Response.Write
            para mostrar mensajes en la página. El servidor procesa
            el código y envía el resultado HTML al navegador.
        </p>

    </section>

    <!-- 3. ADO -->

    <section id="ado">

        <h3 class="section-title">3. ¿Qué es ADO?</h3>

        <p>
            ADO significa <strong>ActiveX Data Objects</strong>.
            Es una tecnología de acceso a datos que permite a las
            aplicaciones conectarse a diferentes sistemas de bases
            de datos.
        </p>

        <h5>Componentes principales</h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Componente</th>
                        <th>Función</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Connection</td>
                        <td>Establece la conexión con la base de datos.</td>
                    </tr>
                    <tr>
                        <td>Recordset</td>
                        <td>Almacena y permite recorrer resultados de consultas.</td>
                    </tr>
                    <tr>
                        <td>Command</td>
                        <td>Permite ejecutar instrucciones SQL y procedimientos.</td>
                    </tr>
                    <tr>
                        <td>Parameter</td>
                        <td>Permite enviar parámetros a las consultas.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5>Funcionamiento de ADO</h5>

        <ol>
            <li>Se establece una conexión con la base de datos.</li>
            <li>Se prepara una instrucción SQL.</li>
            <li>Se ejecuta la consulta.</li>
            <li>Se reciben los resultados.</li>
            <li>Se procesan y muestran los datos.</li>
            <li>Se cierra la conexión.</li>
        </ol>

    </section>

    <!-- 4. ARQUITECTURA -->

    <section id="arquitectura">

        <h3 class="section-title">4. Arquitectura ASP + ADO</h3>

        <p>
            La arquitectura tradicional de una aplicación ASP que utiliza
            ADO permite que el navegador solicite información, el servidor
            procese las instrucciones y ADO establezca la comunicación
            con la base de datos.
        </p>

        <div class="architecture">

            <div class="step">
                <i class="bi bi-laptop text-success"></i>
                <br>
                Usuario / Navegador
            </div>

            <div class="arrow">
                <i class="bi bi-arrow-down"></i>
            </div>

            <div class="step">
                <i class="bi bi-server text-success"></i>
                <br>
                Servidor web IIS
            </div>

            <div class="arrow">
                <i class="bi bi-arrow-down"></i>
            </div>

            <div class="step">
                <i class="bi bi-code-slash text-success"></i>
                <br>
                Página ASP
            </div>

            <div class="arrow">
                <i class="bi bi-arrow-down"></i>
            </div>

            <div class="step">
                <i class="bi bi-database-check text-success"></i>
                <br>
                Componente ADO
            </div>

            <div class="arrow">
                <i class="bi bi-arrow-down"></i>
            </div>

            <div class="step">
                <i class="bi bi-database text-success"></i>
                <br>
                Base de datos
            </div>

        </div>

        <p class="text-secondary mb-0">
            Después de realizar la consulta, los resultados regresan
            al servidor para generar la respuesta que recibirá
            el navegador.
        </p>

    </section>

    <!-- 5. EJEMPLOS -->

    <section id="codigo">

        <h3 class="section-title">5. Ejemplos prácticos de ASP y ADO</h3>

        <h5>5.1. Crear una conexión ADO</h5>

        <p>
            En este ejemplo podemos observar cómo ASP utiliza ADO
            para establecer una conexión con una base de datos MySQL
            mediante un controlador ODBC.
        </p>

        <div class="code-block"><code>&lt;%
Dim conexion

Set conexion = Server.CreateObject("ADODB.Connection")

conexion.Open "Driver={MySQL ODBC 8.0 Unicode Driver};" &amp; _
              "Server=localhost;" &amp; _
              "Database=banca_demo;" &amp; _
              "User=usuario_demo;" &amp; _
              "Password=clave_demo;"

Response.Write("Conexión establecida correctamente")
%&gt;</code></div>

        <div class="info-box">
            <strong>Nota:</strong> Los datos de conexión son ilustrativos.
            Se necesita instalar y configurar el controlador ODBC
            compatible con la versión de IIS y MySQL.
        </div>

        <h5>5.2. Consultar las ventas</h5>

        <p>
            Una consulta SQL permite recuperar información de las ventas
            almacenadas en una base de datos. En este caso utilizamos
            la tabla ticket como ejemplo de Banca Loca.
        </p>

        <div class="code-block"><code>&lt;%
Dim consulta
Dim resultado

consulta = "SELECT id_ticket, codigo_ticket, total " &amp; _
           "FROM ticket WHERE estado = 'activo'"

Set resultado = conexion.Execute(consulta)

Do Until resultado.EOF

    Response.Write("Ticket: " &amp; resultado("codigo_ticket"))
    Response.Write("&lt;br&gt;")

    Response.Write("Total: " &amp; resultado("total"))
    Response.Write("&lt;hr&gt;")

    resultado.MoveNext

Loop

resultado.Close
Set resultado = Nothing
%&gt;</code></div>

        <h5>5.3. Cerrar la conexión</h5>

        <p>
            Cuando terminamos de trabajar con la base de datos,
            debemos cerrar la conexión para liberar los recursos.
        </p>

        <div class="code-block"><code>&lt;%
conexion.Close
Set conexion = Nothing
%&gt;</code></div>

        <p class="text-secondary mt-3 mb-0">
            En una aplicación real también se deben controlar errores,
            validar entradas y utilizar consultas parametrizadas
            para evitar inyecciones SQL.
        </p>

    </section>

    <!-- 6. BANCA LOCA -->

    <section id="banca">

        <h3 class="section-title">6. Aplicación de ASP y ADO en Banca Loca</h3>

        <p>
            Banca Loca es un sistema de administración de bancas de lotería.
            Sus funcionalidades permiten gestionar diferentes procesos
            relacionados con las operaciones del negocio.
        </p>

        <p>
            Para comprender mejor el tema, podemos imaginar cómo se
            implementarían algunos de estos módulos utilizando ASP
            para mostrar la información y ADO para consultar la base
            de datos.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Aplicación de ASP</th>
                        <th>Aplicación de ADO</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Usuarios</td>
                        <td>Formularios de administración.</td>
                        <td>Consultar y registrar usuarios.</td>
                    </tr>
                    <tr>
                        <td>Ventas</td>
                        <td>Mostrar información de ventas.</td>
                        <td>Consultar tickets y montos.</td>
                    </tr>
                    <tr>
                        <td>Tickets</td>
                        <td>Mostrar los boletos registrados.</td>
                        <td>Recuperar detalles de jugadas.</td>
                    </tr>
                    <tr>
                        <td>Sorteos</td>
                        <td>Mostrar sorteos disponibles.</td>
                        <td>Consultar fechas y horarios.</td>
                    </tr>
                    <tr>
                        <td>Pagos</td>
                        <td>Mostrar información de pagos.</td>
                        <td>Consultar operaciones registradas.</td>
                    </tr>
                    <tr>
                        <td>Reportes</td>
                        <td>Generar páginas de resultados.</td>
                        <td>Recuperar datos para los informes.</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>

    <!-- 7. COMPARACIÓN -->

    <section id="comparacion">

        <h3 class="section-title">7. Comparación tecnológica</h3>

        <p>
            Actualmente Banca Loca utiliza una arquitectura basada en PHP,
            Python, FastAPI y MySQL. ASP y ADO representan una alternativa
            tecnológica diferente para desarrollar aplicaciones web.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Característica</th>
                        <th>ASP / ADO</th>
                        <th>Banca Loca actual</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Servidor web</td>
                        <td>IIS</td>
                        <td>Apache / entorno de ejecución Python</td>
                    </tr>
                    <tr>
                        <td>Lenguaje web</td>
                        <td>VBScript / JScript</td>
                        <td>PHP</td>
                    </tr>
                    <tr>
                        <td>Acceso a datos</td>
                        <td>ADO</td>
                        <td>MySQL mediante controladores y consultas</td>
                    </tr>
                    <tr>
                        <td>API</td>
                        <td>No es obligatoria</td>
                        <td>FastAPI</td>
                    </tr>
                    <tr>
                        <td>Base de datos</td>
                        <td>Compatible con distintas fuentes de datos</td>
                        <td>MySQL</td>
                    </tr>
                    <tr>
                        <td>Arquitectura</td>
                        <td>ASP + ADO</td>
                        <td>PHP + FastAPI + MySQL</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="info-box">
            <strong>Importante:</strong>
            ASP/ADO no forma parte de la arquitectura que actualmente
            ejecuta Banca Loca. Este laboratorio es una demostración
            académica independiente y no sustituye la implementación
            existente.
        </div>

    </section>

    <!-- 8. VENTAJAS Y DESVENTAJAS -->

    <section id="ventajas">

        <h3 class="section-title">8. Ventajas y desventajas</h3>

        <div class="row g-4">

            <div class="col-md-6">

                <h5 class="text-success mt-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Ventajas
                </h5>

                <ul>
                    <li>Permite generar páginas dinámicas.</li>
                    <li>Facilita el acceso a diferentes fuentes de datos.</li>
                    <li>Permite ejecutar consultas SQL.</li>
                    <li>Puede integrarse con otros componentes de Microsoft.</li>
                    <li>Facilita el desarrollo de aplicaciones web tradicionales.</li>
                </ul>

            </div>

            <div class="col-md-6">

                <h5 class="text-danger mt-0">
                    <i class="bi bi-dash-circle me-2"></i>
                    Desventajas
                </h5>

                <ul>
                    <li>ASP clásico es una tecnología antigua.</li>
                    <li>Requiere un entorno compatible como IIS.</li>
                    <li>Necesita controladores adecuados para acceder a los datos.</li>
                    <li>Su mantenimiento puede ser más complicado en sistemas modernos.</li>
                    <li>Existen alternativas actuales con mayor soporte tecnológico.</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- 9. CONCLUSIÓN -->

    <section id="conclusion" class="conclusion">

        <h3 class="section-title">9. Conclusión</h3>

        <p>
            El estudio de ASP y ADO nos permite comprender cómo se
            desarrollaban aplicaciones web dinámicas y cómo se establecía
            la comunicación entre un servidor y una base de datos.
        </p>

        <p>
            A través de este laboratorio pudimos conocer los componentes
            principales de ambas tecnologías, su arquitectura,
            sus características y algunos ejemplos de aplicación
            relacionados con un sistema de administración de bancas
            de lotería.
        </p>

        <p class="mb-0">
            También pudimos comparar este modelo tradicional con la
            arquitectura actual de Banca Loca, basada en PHP, FastAPI
            y MySQL. Esto nos ayuda a comprender que existen diferentes
            herramientas para desarrollar aplicaciones y que cada
            tecnología tiene sus propias características y formas
            de trabajar.
        </p>

    </section>

    <div class="text-center mb-4">
        <button class="btn btn-verde" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>
            Imprimir laboratorio
        </button>
    </div>

</main>

<footer class="footer">
    <strong>Banca Loca</strong>
    <br>
    Laboratorio académico ASP / ADO
    <br>
    Todos los derechos reservados.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
