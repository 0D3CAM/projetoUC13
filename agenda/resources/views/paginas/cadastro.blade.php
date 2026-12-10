<x-layout titulo="Cadastrar">
    <form action="/cadastrar/salvar" method="GET">
        @csrf <!-- Comandar a abertura e fechamento do servidor -->
        <br><br>
        <h2 style="text-align: center"; >Faça o cadastro do evento incluindo todos os dados para adicionar ao calendário.</h2>

        <div class="formulario" style="text-align: center";>
        
        <label>Nome do Evento: </label>
        <input type="text" name="nomeEvento"></input>
<?php
            if (isset($_POST['nomeEvento'])) {
                echo "Preencha os dados";
                }
?>


        <br><br>    
        <label>Data Compromisso: </label>
        <input type="date" name="dataEvento"/><br><br>
        <hr>
        <label>Descrição: </label>
        <textArea type="text" name="descricao"></textArea>

        <br><br>

        <label>valor Cachê: R$</label>
        <input type="text" inputmode="decimal" name="valorCache"></input>
        
        <br><br>

        <label>Rider tecnico/camarim: </label>
        <textArea type="text" name="riderCamarim"></textArea>
        
        </div>

        <br><br>
            <div class="botoes" style="text-align: center";>
                <button type="submit">Salvar</button>
            </div>
    </form>
 
            <a href="/"><button>Voltar</button></a>



</x-layout>
  