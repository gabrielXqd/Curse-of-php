<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, PUT");
header("Access-Control-Allow-Headers: Content-Type");

require_once "db.php";
require_once "uid.php";

$id = gerarUuid();

$method = $_SERVER["REQUEST_METHOD"];
if ($method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
   if (
    !empty($data["nome"])&&
    !empty($data["email"])&&
    !empty($data["senha"])&&
    !empty($data["telefone"])&&
    !empty($data["endereco"])&&
    !empty($data["estado"])&&
    !empty($data["data_nascimento"])
)
    
    {
        $nome = $data["nome"];
        $email = $data["email"];
        $senha = $data["senha"];
        $telefone = $data["telefone"];
        $endereco = $data["endereco"];
        $estado = $data["estado"];
        $data_nascimento = $data["data_nascimento"];  



             if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            http_response_code(400);
            echo json_encode(["mensagem" => "O formato de email nao e valido"], JSON_UNESCAPED_UNICODE);
            exit;
        }

        
        $result = $conn->query("SELECT id FROM api_usuarios WHERE email = '$email' LIMIT 1");
        if ($result && $result->num_rows > 0) {
            http_response_code(400);
            echo json_encode(["mensagem" => "Este e-mail já está em uso.", "email" => $email], JSON_UNESCAPED_UNICODE);
            exit;
        }


// 🔒 validação de senha forte
function validarSenhaForte($senha)
{
    // mínimo 8 caracteres, pelo menos 1 maiúscula, 1 minúscula, 1 número e 1 caractere especial
    $regex = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";
    return preg_match($regex, $senha);
}

    if(!validarSenhaForte($senha)){
        http_response_code(400);
        echo json_encode(["mensagem" => "mínimo 8 caracteres, pelo menos 1 maiúscula, 1 minúscula, 1 número e 1 caractere especial"], JSON_UNESCAPED_UNICODE);
    exit;
    }

    
     $senha = password_hash($senha, PASSWORD_DEFAULT);

        if(!ctype_digit($telefone)){
            echo json_encode(["mensagem" => "O telefone deve conter apenas números."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $tamanho = strlen($telefone);

        if($tamanho < 9){
            echo json_encode(["mensagem" => "O telefone deve ter pelo menos 9 dígitos."], JSON_UNESCAPED_UNICODE);
            exit;
        } elseif ($tamanho > 11){
            echo json_encode(["mensagem" => "O telefone deve ter no máximo 11 dígitos."], JSON_UNESCAPED_UNICODE);
            exit;
        }

        
        $sql = "INSERT INTO api_usuarios(nome, email, senha, telefone, endereco, estado, data_nascimento) VALUES (
            '$nome', '$email', '$senha', '$telefone', '$endereco', '$estado', '$data_nascimento'
        )";

        if ($conn->query($sql)) {
            echo json_encode(["mensagem" => "Usuario cadastrado com sucesso!"], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "Não foi possível concluir o cadastro."], JSON_UNESCAPED_UNICODE);
        }
    } else {
        http_response_code(400);
        echo json_encode(["erro" => "Preencha todos os campos obrigatórios."], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
?>