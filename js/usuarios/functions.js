// btnLogin

$(document).ready(function() {
    // -> CARGAR USUARIO
    $("#user").on("blur", function (e) {
        var user = $("#user").val();
        var ruta =  $("#msjUser").attr("name");
    
        $.ajax({
            method: "POST",
            url: ruta,
            data: {usuario: user}
        })
        // -> Proceso correcto
        .done(function(respuesta) {
            switch (respuesta.trim()) {
                case "Usuario Incorrecto":
                    styleText("#msjUser", "#user", false);
                    break;
                default:
                    styleText("#msjUser", "#user", true);
            }
            $("#msjUser").html(respuesta);
        })
        // -> Proceso con error
        .fail(function() {
            alerta("ERROR");
        });
    });

    // -> VALIDAR LOGIN
    $("#ingresar").on("click", function (e) {
        var user = $("#user").val();
        var pass = $("#password").val();
        var ruta =  $("#msjPassword").attr("name");

        if (user.trim().length > 0 && pass.trim().length > 0) {
            $.ajax({
                method: "POST",
                url: ruta,
                data: 
                {
                    usuario: user,
                    password: pass
                }
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                switch (respuesta.trim()) {
                    case "Contrasena Incorrecta":
                        styleText("#msjPassword", "#password", false);
                        $("#msjPassword").html(respuesta);
                        break;
                    case "No Posee Acceso Al Modulo":
                        styleText("#msjPassword", "#password", false);
                        $("#msjPassword").html(respuesta);
                        break;
                    default:
                        styleText("#msjPassword", "#password", true);
                        $("#msjPassword").html("");
                        $('#frmLogin').submit();
                }
            })
            // -> Proceso con error
            .fail(function() {
                alerta("ERROR");
            });
        } else {
            if (user.trim().length < 1) {
                styleText("#msjPassword", "#user", false);
            }
            if (pass.trim().length < 1) {
                styleText("#msjPassword", "#password", false);
            }
            $("#msjPassword").html("Rellene todos los campos.");
        }
        
    });
});


