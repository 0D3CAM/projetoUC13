<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class login extends Controller
{
    public function index()
    {
        return view('paginas.index');
    }

    public function login(string $login,string $senha)
    {        
        {
            try {
                $conn = $conexao->conectar();
                $sql = "SELECT codigo, nome, email, senha FROM cliente";
                $result = mysqli_query($conn, $sql);

                while ($dados = mysqli_fetch_Array($result)) {
                    if ($dados['email'] == $email && password_verify($senha, $dados['senha'])) {
                        session_start();
                        $_SESSION['codigo'] = $dados['codigo'];
                        $_SESSION['nome']   = $dados['nome'];

                        header('location:boasvindas.php');
                        exit;
                    } 
                }
                return "Login e/ou senha incorretos!";
            }
            catch (Exception $erro) {
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }
    
}
