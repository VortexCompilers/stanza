<?php
/*
  DECLARATION OF ARTIFICIAL INTELLIGENCE USE
Tool: ChatGPT, Claude
Stage: Development

Purpose: Assistance in the development and understanding of JavaScript,
as well as the identification and correction of bugs related to margins, padding, 
positioning, responsiveness and other aspects of CSS.

Validation: Code analyzed, adapted, and tested by the student.

*/

require_once __DIR__ . '/lang/load.php';
require_once __DIR__ . '/../backend/edit.php';
?>
<!DOCTYPE html>
<html lang="<?= $htmlLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="css/color.css">
    <link rel="stylesheet" href="css/edit.css">
   <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/nav.css">
    <title>Stanza</title>
</head>
<body>


<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>


<main>

<form id="edit-form" action="../backend/update.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $id ?>">



<!-- Web bar -->
<div class="mainoverlay"></div>

<div class="bar">
    <div class="barhead">
        <a href="read.php?id=<?= $id ?>" id="exitarrow">←</a>
        <h1><?= translator('action_edit') ?></h1>
        <button type="button" id="fecharBar">✕</button>
    </div>
    

<div class="barcontent">
    <div class="img">
        <?php if ($text['cover_image']): ?>
            <img src="img/uploads/<?= htmlspecialchars($text['cover_image']) ?>"
                 alt="<?= translator('editor_current_cover_alt') ?>"
                 style="object-fit:cover;">
        <?php endif; ?>
    </div>

     <input
        type="file"
        id="image-picker"
        name="cover_image"

        accept="image/png, image/jpeg, image/webp"
        />





    <h2><?= translator('editor_title') ?></h2>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($text['title']) ?>">

    <h2><?= translator('editor_description') ?></h2>
    <textarea id="description" name="description"><?= htmlspecialchars($text['description']) ?></textarea>






    <h2><?= translator('editor_category') ?></h2>
        <select id="category" name="category">
            <option value="book"   <?= $text['category'] === 'book'   ? 'selected' : '' ?>><?= translator('category_book') ?></option>
            <option value="poetry" <?= $text['category'] === 'poetry' ? 'selected' : '' ?>><?= translator('category_poetry') ?></option>
            <option value="story"  <?= $text['category'] === 'story'  ? 'selected' : '' ?>><?= translator('category_story') ?></option>
        </select>

    <h2><?= translator('catalog_tags_label') ?></h2>
    <div class="tag-picker">
        <?php foreach ($genres as $genre): ?>
            <?php $genreId = (int) $genre['id']; ?>
            <input type="checkbox" name="tags[]" id="tag_<?= $genreId ?>" value="<?= $genreId ?>" <?= in_array($genreId, $selectedTags, true) ? 'checked' : '' ?>>
            <label for="tag_<?= $genreId ?>"><?= htmlspecialchars($genre['name']) ?></label>
        <?php endforeach; ?>
    </div>


    <!-- Content language: each option stays in its own language, not translated -->
    <h2><?= translator('editor_language') ?></h2>
        <select id="language" name="language">
            <option value="enus" <?= $text['language'] === 'enus' ? 'selected' : '' ?>>English</option>
            <option value="ptbr" <?= $text['language'] === 'ptbr' ? 'selected' : '' ?>>Português</option>
            <option value="es"   <?= $text['language'] === 'es'   ? 'selected' : '' ?>>Español</option>
        </select>




    <h2><?= translator('editor_visibility') ?></h2>

    <div class="visibt">

        <input type="radio" name="visibility" id="public" value="public"
               <?= $text['visibility'] === 'public' ? 'checked' : '' ?>>
        <label for="public"><?= translator('visibility_public') ?></label>

        <input type="radio" name="visibility" id="private" value="private"
               <?= $text['visibility'] === 'private' ? 'checked' : '' ?>>
        <label for="private"><?= translator('visibility_private') ?></label>

    </div>

            <h2><?= translator('editor_font_size') ?></h2>
            <input type="number" id="fontsize" name="fontsize" value="18" min="1" max="40">

        <!-- save/delete buttons -->
        <div class="btmbuttons">
            <button type="submit" class="svv"><?= translator('action_save') ?></button>
            <a class="excluir"
            href="../backend/delete.php?id=<?= $id ?>"
            onclick="return confirm('<?= translator('editor_confirm_delete') ?>');">🗑</a>
        </div>

    </div>
</div>
<!-- Web bar end -->






<!-- Mobile -->
 <div class="mbbt1">
    <a href="read.php?id=<?= $id ?>" style="margin:0;">&lt;</a>

    <button type="button" id="abrirBar" style="margin-left:auto;">⋮</button>
</div>




    <label style="display:none;" for="body"><?= translator('editor_body_label') ?></label>
    <textarea id="body" name="body"><?= htmlspecialchars($text['body']) ?></textarea>


<!-- fonts change -->
<script>
    const fonts = document.querySelector("#fontsize");
    const bd = document.querySelector("#body");
    
    function changefont(){
        bd.style.fontSize = fonts.value + "px";
        bd.style.lineHeight = (Number(fonts.value) + 8) + "px"
    }

    fonts.addEventListener("change", changefont);
</script>






    <!-- !!!! -->
    <div class="mbbt2">
        <label>12 <?= translator('editor_words') ?></label>

        <label>226 <?= translator('editor_characters') ?></label>

        <label for="fontsize"><?= translator('editor_font_size_inline') ?> </label>
        <input type="number" id="fontsize" name="fontsize" min="1" max="40">
    </div>



</form>
</main>


<script>
    const bar = document.querySelector(".bar");
    const overlay = document.querySelector('.mainoverlay');
     const abrir = document.querySelector("#abrirBar");
    const fechar = document.querySelector("#fecharBar");

    fechar.addEventListener("click", function() {
        bar.style.display = "none";
        overlay.style.display = "none";  
    });

    abrir.addEventListener("click", function() {
        bar.style.display = "block";
        overlay.style.display = "block";
    });

    overlay.addEventListener("click", function() {
       bar.style.display = "none";  
       overlay.style.display = "none"; 
    });
</script>


</body>
</html>
