<?php

    $url="http://localhost/api_compras/sacola_compras.php";
    $pegar=file_get_contents($url);

    $produto=[
            "codigo"=>"03",
            "nome"=>"bota",
            "quantidade"=>0,
            "valor_unitario"=>25000,
            "tamanho"=>"43",
            "cor"=>"azul"
    ];

    $estruturaHttp=[
        'http'=>[
            'method'=>"DELETE",
            'header'=>"Content-Type: application/json\r\n",
            'content'=>json_encode($produto)
        ]
    ];

    $contexto = stream_context_create($estruturaHttp);

    $pegar = file_get_contents($url,false,$contexto);

    echo $pegar;
