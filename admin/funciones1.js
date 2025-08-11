/* $(document).ready(function(){

    $("#btn_insert1").click(function(){
        alert("entro");
       var  id=$("#nombre").val(),
             usuario=$("#usuario").val(),
             password=$("#passw").val(),
             c=$("#cargo");
             alert("entro");
         $.post("insertar.php",{ "nombre": id, "usuario": usuario, "contraseña": password, "id_cargo": c}, function(data, status){
               $("#servidor").html(data);
               alert(data);
         });
    });

}); */

$(document).ready(function(){
    $("#btn_consultar").click(function(){

        var esperar =2000;
        $.ajax({

            url:"consultar.php",
            beforeSend : function(){
                $('#consultar').text('Cargando...');
            },
            success :function(data){
                setTimeout(function(){
                    $('#consultar').html(data);
                },esperar
                );
            }
        })
    });
});