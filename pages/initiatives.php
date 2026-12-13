<?php
include_once( "../config/symbini.php" );
header( "Content-Type: text/html; charset=" . $charset );
?>
<html>
<head>
    <title><?php echo $defaultTitle ?> Initiatives</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/base.css?<?php echo filemtime($SERVER_ROOT . '/css/base.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/main.css?<?php echo filemtime($SERVER_ROOT . '/css/main.css'); ?>">
    <meta name='keywords' content=''/>
    <?php include_once($SERVER_ROOT.'/includes/googleanalytics.php'); ?>
</head>
<body>
<?php include("$SERVER_ROOT/header.php"); ?>
<div class="info-page">
    <section id="titlebackground" class="title-initiatives">
        <div class="inner-content">
            <h1>Our Initiatives</h1>
        </div>
    </section>
    <section>
        <div class="inner-content">
            <!-- PLACEHOLDER: replace this intro with real text. -->
            <h2 class="subhead">[One-sentence summary of what the Alliance's initiatives aim to achieve for lichen conservation.]</h2>
            <p>[Short introduction: why these initiatives exist, who they serve, and how people can get involved. Two or three sentences.]</p>

            <?php
            // PLACEHOLDER content: edit the text here; the HTML below repeats it for each initiative.
            $initiatives = [
                ['id' => 'initiative-1', 'name' => '[1,000 Assessments]'],
                ['id' => 'initiative-2', 'name' => '[Lost Lichens: A Continental Search for Rare Species]'],
                ['id' => 'initiative-3', 'name' => '[Lichen Conservation Alliance Resources Hub]'],
		        ['id' => 'initiative-4', 'name' => '[Lichens in Action]'],
            ];
            foreach ($initiatives as $init) {
            ?>
            <div class="row two-col-row" id="<?php echo $init['id']; ?>">
                <div class="column-right col-md-4 order-1 order-md-2 pt-5">
                    <figure class="figure w-100">
                        <!-- PLACEHOLDER photo: replace this div with an <img class="figure-img img-fluid"> -->
                        <div class="embed-responsive embed-responsive-4by3 bg-light border rounded">
                            <div class="embed-responsive-item d-flex align-items-center justify-content-center text-muted">
                                Photo placeholder (4:3)
                            </div>
                        </div>
                        <figcaption class="figure-caption">[Photo caption and credit.]</figcaption>
                    </figure>
                </div>
                <div class="column-main col-md-8 order-2 order-md-1 pr-md-5">
                    <h2><?php echo $init['name']; ?></h2>
                    <p>[What this initiative does and why it matters. Two or three sentences.]</p>
                    <ul>
                        <li>[Goal or activity]</li>
                        <li>[Goal or activity]</li>
                        <li>[Partner or location]</li>
                    </ul>
                    <p><a href="#">[Learn more / Get involved link]</a></p>
                </div>
            </div>
            <?php } ?>
        </div> <!-- .inner-content -->
    </section>
</div> <!-- .info-page -->
<?php include( $serverRoot . "/footer.php" ); ?>
</body>
</html>