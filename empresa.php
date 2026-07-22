<?php
require_once 'classes/bancoDeDados.php';
require_once 'modelos/Empresa.php';

router_add('salvar_dados_empresa', function () {
    $objeto_empresa = new Empresa();
    echo json_encode(['status' => (bool) $objeto_empresa->salvar_dados($_REQUEST)], JSON_UNESCAPED_UNICODE);

    // echo json_encode(['status' => (bool) true, 'dados' => $_REQUEST], JSON_UNESCAPED_UNICODE);
});

router_add('cadastro_empresa', function () {
    echo 'cadastro_empresa';
});
?>