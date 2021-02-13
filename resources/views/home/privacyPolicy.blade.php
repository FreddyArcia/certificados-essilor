@extends('layouts/_plainText')

@section('description')

@endsection

@section('keywords')

@endsection

@section('headers')
    <style>
        * {
            font-size: initial;
        }
        p, li {
            font-size: 15px !important;
            text-align: justify;
        }
        h1 {
            font-size: 30px;
            text-align: center;
        }
        h2 {
            text-align: center;
            font-size: 20px;
            margin: 15px 0;
        }
        ul {
            margin: 15px 0;
        }
        li {
            padding: 0 0 0 15px;
            list-style: inside;
        }
        .header.plainText {
            height: auto;
            text-align: center;
            z-index: 9;
            position: relative;
        }
        .header.plainText span.contLogo {
            width: 100px;
            height: 100px;
        }
        .plainText .imgBackground {
            position: fixed;
            top: 0;
            left: 0;
            z-index: -2;
            opacity: .1;
            width: 100%;
            height: 100%;
            filter: blur(10px);
        }
    </style>
@endsection

@section('content')
    <div class="imgBackground">
        <img src="{{asset('img/home/img002DT.jpg')}}" alt="">
    </div>
    <section class="sectionFullWidth paddingHeight">
        <div class="raw W100 sectionBoxed">
            <div class="column W100">
                <div class="contPlainText">
                    <h1><b>Aviso de Privacidad</b></h1>
                    <h2><b>Páginas Web</b></h2><br>
                    <p>Por el presente Aviso de Privacidad, nosotros, <b>Servioptica SAS,</b> le informamos sobre los datos personales que recopilamos sobre usted cuando visita nuestra página web o utiliza nuestros servicios, por qué los recopilamos y qué hacemos con ellos. Sus datos personales se refiere a cualquier información relacionada con usted, en particular su nombre y datos de contacto como dirección del domicilio, número de teléfono y dirección de correo electrónico</p><br>

                    <p>Lea atentamente este documento ya que es muy importante que entienda bien cómo tratamos sus datos personales y cómo protegemos su privacidad. Si tiene alguna pregunta sobre el uso que hacemos de sus datos personales, puede ponerse en contacto con nosotros usando los datos de contacto que facilitamos a continuación</p><br>

                    <p><b>RAZÓN SOCIAL: SERVIOPTICA SAS</b></p><br>
                    <p><b>DIRECCIÓN: CLL 75A # 20A - 55</b></p><br>
                    <p><b>TELÉFONO: 3458088</b></p><br>

                    <h2><b>¿QUÉ DATOS PERSONALES RECOPILAMOS CUANDO VISITA NUESTRAS PÁGINA WEB O SITIOS WEB?</b></h2><br>

                    <p>Cuando accede a nuestras páginas web o sitios en internet, recopilamos y guardamos automáticamente algunos de sus datos en los registros de nuestros servidores y en cookies, que son pequeños ficheros que enviamos a su ordenador cuando visita nuestra página web.</p><br>

                    <p>Estos datos no nos permiten identificarle directamente. Sin embargo, registramos datos relacionados con su navegación por nuestras páginas web y sitios, como las páginas a las que ha accedido, la fecha y hora en que accedió a ellas, sus consultas y búsquedas, información sobre su dispositivo (modelo de hardware, versión del sistema operativo, identificador único de dispositivo, dirección del protocolo de Internet, configuración del hardware, tipo de navegador, idioma del navegador), la fecha y hora de su solicitud y la URL de referencia.</p><br>

                    <p>No es necesario que nos facilite sus datos personales si solo quiere visitar nuestras páginas web y sitios. Esto significa que puede negarse a aceptar cookies configurando su navegador (para más información, consulte el apartado ‘Ayuda’ de su navegador). Sin embargo, rechazar las cookies puede alterar su navegación por nuestra página web, impidiéndole el acceso a ciertas partes de ella</p><br>

                    <p>Según las actividades que usted realice en nuestras páginas web y sitios, podremos recopilar las siguientes categorías de datos personales:</p><br>


                    <ul>
                        <li>Datos de identificación incluido su nombre, número de teléfono, dirección de correo electrónico</li>
                        <li>Datos financieros incluidos, en particular, los datos de su tarjeta de crédito</li>
                        <li>Datos de TI incluidos los datos relacionados con su navegación por nuestra página web, como las páginas a las que ha accedido, la fecha y hora en que accedió a ellas, sus consultas y búsquedas, información sobre su dispositivo (modelo de hardware, versión del sistema operativo, identificadores únicos de dispositivo, dirección del protocolo de Internet, configuración del hardware, tipo de navegador, idioma del navegador), la fecha y hora de su solicitud y la URL de referencia</li>
                    </ul>

                    <h2><b>¿CÓMO UTILIZAMOS LOS DATOS PERSONALES QUE RECOPILAMOS?</b></h2><br>

                    <p>Solo utilizamos sus datos personales dentro de los límites autorizados por las leyes y regulación vigente. En ocasiones, podemos utilizar sus datos personales porque las leyes o regulación así nos lo exijan. En cualquier caso, no tomamos decisiones automatizadas basadas exclusivamente en el tratamiento automático que puedan tener consecuencias legales para usted o que puedan afectarle considerablemente.</p><br>

                    <p>Utilizamos sus datos personales referidos en la sección anterior para permitirle usar la página web; contactarlo en caso de que realice solicitudes en la misma o de que exprese interés por algún producto o servicio.</p><br>

                    <h2><b>¿DURANTE CUÁNTO TIEMPO CONSERVAMOS LOS DATOS PERSONALES QUE RECOPILAMOS?</b></h2><br>

                    <p>Los periodos de conservación de sus datos personales dependen de la finalidad para la que han sido recopilados. Aunque no podamos resumir los distintos periodos de conservación en un formato razonablemente inteligible en la presente declaración, queremos que sepa que solo conservaremos sus datos personales durante el tiempo (i) que sea necesario para el fin pertinente, (ii) que sea necesario para llevar a cabo nuestra valoración, (iii) que haya dado su consentimiento, y/o (iv) que estipulen las leyes de conservación y/o retención de información.</p><br>

                    <h2><b>¿COMPARTIMOS SUS DATOS PERSONALES?</b></h2><br>

                    <p>Tenga en cuenta que podemos compartir sus datos personales con nuestras empresas afiliadas, subordinadas, subsidiarias o casa matriz, para el desarrollo de las finalidades aquí mencionadas. Igualmente, podremos compartir su información con terceros que contratemos para la realización de las actividades mencionadas. Estos terceros podrán estar localizados en países con niveles de protección de datos diferentes a los aquí establecidos. En todo caso, los datos siempre serán tratados bajo estrictas medidas de seguridad y confidencialidad.</p><br>

                    <h2><b>¿CÓMO PROTEGEMOS SUS DATOS PERSONALES?</b></h2><br>

                    <p>Hemos adoptado las medidas necesarias para proteger sus datos personales del acceso, uso o divulgación no autorizados, incluidas, entre otras, las medidas siguientes:</p><br>


                    <ul>
                        <li>Aplicamos y mantenemos sofisticadas medidas técnicas para garantizar que sus datos personales sean registrados y tratados con total confidencialidad y seguridad;</li>
                        <li>Aplicamos  y  mantenemos  las  restricciones  de  acceso  a  sus  datos  personales  adecuadas,  y controlamos el acceso, uso y transferencia de datos personales;</li>
                        <li>Todos nuestros empleados que tengan acceso a sus datos personales tienen que suscribir acuerdos de confidencialidad o similares, que les obligan a cumplir con nuestros requisitos de confidencialidad y privacidad de datos;</li>
                        <li>Los socios comerciales y proveedores de servicios externos con los que podamos compartir sus datos personales deben cumplir con los requisitos de confidencialidad y privacidad de datos aplicables;</li>
                        <li>Proporcionamos formación sobre confidencialidad y privacidad de datos periódicamente a nuestros empleados y terceros que tengan acceso a datos personales.</li>
                    </ul>

                    <h2><b>¿QUÉ DERECHOS TIENE?</b></h2><br>

                    <p>Conforme a la regulación aplicable el titular de los datos, tiene derecho a:</p><br>


                    <ul>
                        <li>Acceder, rectificar y/o suprimir sus datos personales;</li>
                        <li>Limitar u oponerse a su tratamiento;</li>
                        <li>Indicarnos que no quiere recibir información de marketing;</li>
                        <li>En algunas circunstancias, solicitar que parte de sus datos personales le sean transferidos a usted o a un tercero;</li>
                        <li>Cuando el tratamiento de sus datos personales se base en su consentimiento, revocar su consentimiento, sin que esto afecte a la licitud de nuestro tratamiento basada en su consentimiento previo a la revocación.</li>
                        <li>Los demás derechos consagrados en la regulación aplicable.</li>
                    </ul>

                    <p>Nos comprometemos a permitirle ejercer sus derechos y, en este sentido, puede ponerse en contacto con nosotros usando la información de contacto indicada al principio del presente documento. En cualquier solicitud de información, nos deberá facilitar la siguiente información para que podamos responder a su solicitud con la debida consideración:</p><br>


                    <ul>
                        <li>Su nombre y apellidos, y una fotocopia de su documento de identidad;</li>
                        <li>Su solicitud específica (en otras palabras, qué derechos quiere ejercer); y</li>
                        <li>La fecha de la solicitud y su firma (si envía su solicitud por correo postal).</li>
                    </ul>

                    <h2><b>CAMBIOS EN EL PRESENTE DOCUMENTO</b></h2><br>

                    <p>Revisamos periódicamente nuestros documentos para garantizar que se ajusten a las nuevas leyes y regulaciones relativas a la protección de datos. Pero, aunque lo dispuesto en este Aviso de Privacidad pueda cambiar de vez en cuando, no reduciremos sus derechos en virtud del presente documento sin su consentimiento explícito.</p><br>

                    <h2><b>POLÍTICA DE TRATAMIENTO DE DATOS</b></h2><br>
                    <p>Sus datos serán tratados de conformidad con la Política de Tratamiento de Datos del Grupo Essilor que se puede solicitar a nuestra información de contacto.</p><br>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script type="text/javascript" src="{{asset('js/views/home.js')}}"></script>
@endsection

