<?php
/*
AI USE DECLARATION

Tool: Claude Code
Stage: Development
Purpose: Turning the "Recently viewed" carousel from static mockup markup
         into a PHP loop over $recently_viewed (backend/home.php), mirroring
         the "Most viewed" block and escaping output with htmlspecialchars()
         (issue #43); Adding Javascript for interactive Save button in post.
Validation: Hit the page over curl with a logged-in session cookie and with
            no cookie; compared the rendered <a href="read.php?id=..."> rows
            against the reading_logs/texts data returned by the backend
            query. Dev to confirm visually in the browser.

Tool: Chat GPT
Stage: Development
Purpose: Assistance with CSS for text clamp and overflow in titles.
Validation: Code analyzed and adapted by the student.

*/
require_once __DIR__ . '/lang/load.php';
require_once __DIR__ . '/../backend/home.php';
?>
<!DOCTYPE html>
<html lang="<?= $htmlLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="css/color.css">
    <link rel="stylesheet" href="css/homestt.css">
    <link rel="stylesheet" href="css/post.css">
  <link rel="stylesheet" href="css/header.css">
 <script src="js/savebt.js" defer></script>
  
 <link rel="icon" type="image/png" href="img/logo.png">
    <title>Stanza</title>
</head>
<body>


<?php include 'header.php'; ?>

<main>


<div class="searchback">
    <div class="searchsec">
        <form action="search.php" class="search">
            <input type="search" placeholder="<?= translator('home_search_placeholder') ?>" name="search">
            <button type="submit"><?= translator('action_search') ?></button>
        </form>
    </div>
</div>

<h1><?= translator('home_recently_viewed') ?> </h1>

    <div class="carousel-wrapper">
        <div class="carousel"> 
                <?php foreach ($recently_viewed as $text): ?>
                    <div class="post">
                        <div class="img">
                            <?php if ($text['cover_image']): ?>
                                <img src="img/uploads/<?= htmlspecialchars($text['cover_image']) ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="info">
                             <a href="read.php?id=<?= (int) $text['text_id'] ?>" title="<?= htmlspecialchars($text['title']) ?>">
                               <?= htmlspecialchars($text['title']) ?>
                            </a>
                                                        
                            <h2><?= htmlspecialchars($text['category']) ?></h2>
                            <div class="postfooter">
                                <h3><?= (int) $text['read_count'] ?> <?= translator('views') ?></h3>
                                 <button><i class="bi bi-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

        </div>
    </div>


    <!--
        <h1><?= translator('home_explore_by') ?></h1>

        <div class="Csection">
            <div class="card">
                <h1><?= translator('home_card_books') ?></h1>
                <a href="OUTRO LINK"> o </a>
            </div>
            <div class="card" style="background-color:steelblue;">
                <h1><?= translator('home_card_poetry') ?></h1>
                <a href="OUTRO LINK"> o </a>
            </div>
            <div class="card" style="background-color:dodgerblue;">
                <h1><?= translator('home_card_stories') ?></h1>
                <a href="OUTRO LINK"> o </a>
            </div>
        </div>
    -->


      <!--  <div class="Bsection">
        <p>STANZA <span style="color: var(--tertiary); font-weight: normal;"><?= translator('home_tops') ?></span></p>
                            -->

        <h1><?= translator('home_most_viewed') ?></h1>

        <div class="carousel-wrapper">
            <div class="carousel">
          
                <?php foreach ($most_viewed as $text): ?>
                   <div class="post">
                        <div class="img">
                            <?php if ($text['cover_image']): ?>
                                <img src="img/uploads/<?= htmlspecialchars($text['cover_image']) ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="info">
                                <a href="read.php?id=<?= (int) $text['id'] ?>" title="<?= htmlspecialchars($text['title']) ?>">
                               <?= htmlspecialchars($text['title']) ?>
                            </a>
                            <h2><?= htmlspecialchars($text['category']) ?></h2>
                            <div class="postfooter">
                                <h3><?= (int) $text['read_count'] ?> <?= translator('views') ?></h3>
                                <button><i class="bi bi-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
    </div>




        <h1><?= translator('home_most_favorited') ?></h1>

<div class="carousel-wrapper">
        <div class="carousel">

                <?php foreach ($most_favorited as $text): ?>
                   <div class="post">
                        <div class="img">
                            <?php if ($text['cover_image']): ?>
                                <img src="img/uploads/<?= htmlspecialchars($text['cover_image']) ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="info">
                                 <a href="read.php?id=<?= (int) $text['id'] ?>" title="<?= htmlspecialchars($text['title']) ?>"> <?= htmlspecialchars($text['title']) ?></a>
                            <h2><?= htmlspecialchars($text['category']) ?></h2>
                            <div class="postfooter">
                                <h3><?= (int) $text['favorites'] ?> <?= translator('favorites') ?></h3>
                                 <button><i class="bi bi-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
</div>



        <h1><?= translator('home_recently_published') ?></h1>

        <div class="carousel-wrapper">
            <div class="carousel">

                <?php foreach ($recents as $text): ?>
                  <div class="post">
                        <div class="img">
                            <?php if ($text['cover_image']): ?>
                                <img src="img/uploads/<?= htmlspecialchars($text['cover_image']) ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="info">
                                <a href="read.php?id=<?= (int) $text['id'] ?>" title="<?= htmlspecialchars($text['title']) ?>">
                               <?= htmlspecialchars($text['title']) ?>
                            </a>
                            <h2><?= htmlspecialchars($text['category']) ?></h2>
                            <div class="postfooter">
                                <h3><?= (int) $text['read_count'] ?> <?= translator('views') ?></h3>
                                 <button><i class="bi bi-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>

  <!-- </div> -->
















    <h1><?= translator('home_saved_texts') ?></h1>

<div class="carousel-wrapper">
        <div class="carousel"> 

                    <div class="post">
                        <div class="img"></div>
                        <div class="info">
                            <a href="LINNNNK">Title Example Like This One</a>
                            <h2>Book</h2>
                          <div class="postfooter">  
                            <h3>232 views</h3>
                             <button><i class="bi bi-bookmark"></i></button>
                          </div>
                        </div>
                    </div>


                    
                    <div class="post">
                        <div class="img"></div>
                        <div class="info">
                            <a href="LINNNNK">Title Example Like This One</a>
                            <h2>Book</h2>
                          <div class="postfooter">  
                            <h3>232 views</h3>
                             <button><i class="bi bi-bookmark"></i></button>
                          </div>
                        </div>
                    </div>


                    
                    <div class="post">
                        <div class="img"></div>
                        <div class="info">
                            <a href="LINNNNK">Title Example Like This One</a>
                            <h2>Book</h2>
                          <div class="postfooter">  
                            <h3>232 views</h3>
                             <button><i class="bi bi-bookmark"></i></button>
                          </div>
                        </div>
                    </div>



                    
        </div>
    </div>
</main>


<script type="module">
    import Chatbox from 'https://cdn.jsdelivr.net/npm/@chatvolt/embeds@4.3.16/dist/chatbox/index.js';

    Chatbox.initBubble({
        agentId: 'cmttdb5b50dfiv16p8udc577t',
    });
</script>

</body>

</html>
