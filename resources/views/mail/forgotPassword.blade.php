Hola {{ $buildForgotPassword->fullName }},
</br>
</br>
</br>
Atendiendo a tu solicitud de recuperar tu contraseña para la óptica: <strong>{{ $buildForgotPassword->store }}</strong>, aquí la tienes:
</br>
</br>
<b>Contraseña:</b> {{ $buildForgotPassword->password }}
</br>
--
