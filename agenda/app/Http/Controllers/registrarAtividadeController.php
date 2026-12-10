<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\registrarAtividadeModel;//conectar control e model


class registrarAtividadeController extends Controller
{
    public function index()
    {
        return view('paginas.index');
    }

    public function telaCadastro()
    {
        return view('paginas.cadastro');
    }

    /* DADOS:
            $table->increments('id');
            $table->string('nome');
            $table->date('dataEvento');
            $table->longText('descricao');
            $table->decimal('valorCache');
            $table->longText('riderCamarim');
            $table->timestamps();
    */

    //Criando o cadastrar na agenda
    public function cadastrar(Request $request){
        //pegar dados da tela
        $nome       = $request->input('nomeEvento');
        $data       = $request->input('dataEvento');
        $descricao  = $request->input('descricao');
        $cache      = $request->input('valorCache');
        $rider      = $request->input('riderCamarim');

        //inserir no banco
        $model = new registrarAtividadeModel();
        $model->nomeEvento      = $nome;        
        $model->dataEvento      = $data;
        $model->descricao       = $descricao;
        $model->valorCache      = $cache;
        $model->riderCamarim    = $rider;
        //Executar
        $model->save();
        return redirect('/cadastrar');
    }

    public function consultar(){
        $ids = registrarAtividadeModel::all();
        return view('paginas.consultar', compact('ids'));
    }//fim do consultar

     public function editar($id){
        $dado = registrarAtividadeModel::findOrFail($id);
        return view('paginas.editar',compact('dado'));
    }//fim do editar
 
     public function atualizar(Request $request, $id){
        registrarAtividadeModel::where('id',$id)->update($request->all());
        return redirect('/consultar');
    }//fim do atualizar

    public function excluir(Request $request, $id){
        registrarAtividadeModel::where('id', $id)->delete($request->all());
        return redirect('/consultar');       
    }

}// fim da classe

