# Localhost Developer Hub

Um dashboard moderno, elegante e responsivo projetado para substituir o redirecionamento padrão do XAMPP (`dashboard/`) na pasta raiz do seu servidor local (`localhost`).

Este painel atua como uma central de controle, facilitando a navegação entre os seus projetos ativos e oferecendo atalhos rápidos para ferramentas de desenvolvimento.

---

## 🚀 Funcionalidades

- **Varredura Automática de Projetos**: Lista de forma automática todos os subdiretórios presentes no seu diretório `htdocs`, gerando um card para cada um com gradientes visuais únicos e consistentes baseados no nome.
- **Detecção Inteligente de Tecnologias**: Identifica e adiciona marcadores (badges) aos projetos de acordo com os arquivos presentes no diretório:
  - `PHP` (se houver arquivos `.php`)
  - `HTML` (se houver arquivos `.html`)
  - `NodeJS` (se encontrar `package.json`)
  - `Composer` (se encontrar `composer.json`)
  - `Git` (se a pasta for um repositório Git ativo)
- **Status do Banco de Dados (MySQL)**: Procura ativa pelo servidor MySQL local. Se estiver online, exibe a versão atual e uma listagem de todos os bancos de dados criados, contendo atalhos rápidos para abri-los diretamente no phpMyAdmin.
- **Ferramentas Integradas**: Atalhos com links diretos para:
  - **phpMyAdmin**
  - **PHP Info** (executado diretamente na página por meio de parâmetro URL)
  - **Painel Original do XAMPP**
- **Busca e Filtros em Tempo Real**:
  - Barra de busca instantânea para encontrar projetos pelo nome ou tags.
  - Filtros rápidos por tecnologia (PHP, HTML, NodeJS, Composer, Git).
  - Ordenação por ordem alfabética (A-Z) ou por modificações mais recentes.

---

## 🛠️ Como Instalar e Usar

1. **Clonar o Repositório**:
   Clone este projeto em uma pasta temporária ou diretamente dentro de `htdocs`.
   ```bash
   git clone <url-do-seu-repositorio> localhost-hub
   ```

2. **Ativar o Painel**:
   Para que o painel se torne a sua página inicial do `localhost`, basta copiar o arquivo `index.php` do repositório e colá-lo na pasta raiz do seu servidor local:
   - No XAMPP (Windows): `C:\xampp\htdocs\index.php`
   *(Recomenda-se fazer um backup do arquivo `index.php` original caso queira restaurar as configurações padrão futuramente).*

3. **Acessar**:
   Abra o seu navegador e acesse:
   ```
   http://localhost/
   ```

---

## 🎨 Personalização

Você pode abrir o arquivo `index.php` e customizar a lista de pastas que deseja ignorar (para que não poluam a visualização dos seus projetos). Procure pela variável `$ignoreList` na linha 53:

```php
$ignoreList = ['.', '..', '.git', '.vscode', '.idea', '.qodo', 'webalizer', 'xampp', 'img', 'dashboard', 'wampthemes', 'wamplangues'];
```

Basta adicionar o nome de qualquer pasta que você não queira ver no painel dentro deste array.
