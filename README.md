# Documentaçao API-Sacola de Compra

### A url base 
```bash
/api/sacola_compras.php
```

E uma API que aceita os métodos `GET`,`POST`,`PUT` e `DELETE` o 'endpoint' de todos os metodos nao muda apartir da url base

### Formato:
- `Contet-Type: application/json`

O arquivo do json deve ser `json/pedido.json` com o formato base
```json
{
    "sacola":{    
    } 
}
``` 
Sendo que cada item tem a chave igual ao seu codigo assim que e colocado

## Get

O método GET e responsvel por retornar a lista com todos os itens 

Exmplo
```json 
{
    "sacola":{
        "01":{
            "codigo":"01",
            "nome":"Camisa polo",
            "quantidade":"1",
            "valor_unitario":"4500",
            "tamanho":"P",
            "cor":"azul",
            "image_url":" "
        }
    } 
}
```

## Post
O método POST e responsavel por adicionar um item novo na sacola

Para Adicionar valores voce deve passar um arquivo json ou array
sendo Obrigatorio passar os campos
- codigo
- nome
- quantidade
- valor_unitario (com o valor em centavos)
- tamanho
- cor

Exemplo
```json
{
    "codigo":"01",
    "nome":"Camisa polo",
    "quantidade":"1",
    "valor_unitario":"4500",
    "tamanho":"P",
    "cor":"azul",
    "image_url":" "
}
```

## PUT
O método PUT e responsavel por alterar dados de produto existente que tenha o mesmo nome, tamanho e cor

para alterar valores voce deve passar um arquivo json ou array
Exemplo
```json
{
    "codigo":"01",
    "nome":"Camisa polo",
    "quantidade":"1",
    "valor_unitario":"6000",
    "tamanho":"P",
    "cor":"azul",
    "image_url":" "
}
```

caso os valores ditos acima forem iguais o salva a alteraçao
caso se não ele retorna uma mensagem de erro
```json
{"msg":"Você deseja adicionar um produto novo"}
```

## DELETE 
O método DELETE e responsavel por remover um dado da lista atraves do codigo

com o comando no json aceitando tanto 
```json
{
    "codigo":"01"
}
```
ou
```json
{
    "id":"01"
}
```
tendo sucesso voce recebe a mensagem 
```json
{"msg":"Produto retirado com sucesso"}
```

Caso o codigo passado não existe na lista 
```json
{"msg":"Produto não existente"}
```

### Observaçoes/Regras

- quantidade e valor_unitario devem ser maiores que zero
- tamanho e cor não devem ser vazios

Em caso de erro o retorno deverá ser:
```json
{"msg":"A quantidade ou Preço do produto invalidos"}
``` 
```json
{"msg":"Cor ou tamanho não informado"}
```



