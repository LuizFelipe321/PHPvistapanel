<?php
include "config.php";

echo "Conexão com o banco realizada com sucesso!";

$conn->close();
?>


<!--1️⃣ Adicionar coluna para arquivos

No VistaPanel, se você puder executar SQL, faça:

ALTER TABLE oi
ADD COLUMN arquivo VARCHAR(255);


Isso cria uma coluna chamada arquivo para armazenar o caminho ou nome do arquivo.

2️⃣ Criar uma pasta para os arquivos no servidor

No servidor (ou painel de arquivos do VistaPanel), crie uma pasta, por exemplo:

uploads/


Todos os arquivos que você enviar serão salvos aqui.

3️⃣ Inserir uma linha com arquivo

Se você já tem a linha, você pode atualizar com o caminho do arquivo:

UPDATE oi
SET arquivo = 'uploads/documento.pdf'
WHERE id = 1;


Se quiser inserir direto ao criar a linha:

INSERT INTO oi (nome, sobrenome, telefone, data_nascimento, email, arquivo)
VALUES ('João', 'Silva', '9999-9999', '1990-01-01', 'joao@email.com', 'uploads/documento.pdf');

4️⃣ Se quiser enviar o arquivo direto pelo painel

No VistaPanel:

Vá na tabela oi

Clique em Editar/Adicionar linha

Na coluna arquivo, normalmente aparece Escolher arquivo ou input de texto

Se for input de texto, coloque apenas o caminho do arquivo (uploads/documento.pdf)

Se tiver botão de upload, selecione o arquivo, ele vai salvar na pasta e preencher automaticamente o caminho

5️⃣ Visualizar os arquivos

Depois de adicionar o arquivo:

SELECT nome, sobrenome, arquivo
FROM oi;


Isso vai mostrar algo assim:

nome	sobrenome	arquivo
João	Silva	uploads/documento.pdf

No seu site ou aplicação, você pode usar o valor da coluna arquivo para mostrar links ou permitir download.

Se você quiser, posso te montar um código HTML/PHP completo que permite subir arquivos direto para a tabela oi e atualizar automaticamente o banco, sem precisar digitar o caminho manualmente.

Quer que eu faça isso?-->