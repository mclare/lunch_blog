<?PHP
date_default_timezone_set('America/Toronto');

function snap_ts(int $ts): int {
  return strtotime(date('Y-m-d', $ts) . ' 12:34:56');
}

$latest = ((int) date('H') < 12) ? snap_ts(strtotime('yesterday')) : snap_ts(time());

if (isset($_GET['t'])) {
  $raw = filter_var($_GET['t'], FILTER_VALIDATE_INT);
  if ($raw === false) {
    http_response_code(400);
    exit('Invalid timestamp.');
  }

  $clean_path = strtok($_SERVER['REQUEST_URI'] ?? '/lunch_blog/', '?');

  // Today or future: temporary 302 to homepage (short-lived, NOT immutable)
  if ($raw >= $latest) {
    header("Cache-Control: public, max-age=60");
    header("Location: $clean_path", true, 302);
    exit;
  }

  $now = snap_ts($raw);

  // Non-canonical past timestamp: permanent 301 to that day's canonical timestamp
  if ($raw !== $now) {
    header("Cache-Control: public, max-age=315360000, immutable");
    header("Location: {$clean_path}?t={$now}", true, 301);
    exit;
  }

  // Canonical historical page: 10-year immutable header aligned with Nginx
  header("Cache-Control: public, max-age=315360000, immutable");
} else {
  $now = $latest;
  // Live homepage: cache for 1 hour, never immutable
  header("Cache-Control: public, max-age=3600");
}

$descriptors = array('awesome','good','great','cool','tasty','worth having again','average','what I expected','smooth and sweet','food');
$styles = array("background-position: left center;","background-position: left;","background-position: right bottom;","background-position: right top;","background-position: center bottom;");

$posts_per_page = 9;
$pandemic_start = 1584374481;
$pandemic_end   = 1700000000;
$self           = htmlspecialchars(strtok($_SERVER['REQUEST_URI'], '?'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Matt Clare's Lunch Blog</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A blog of what Matt Clare eats for lunch">
    <meta name="author" content="Matt Clare">
    <meta itemprop="image" content="https://mattclare.ca/lunch_blog/images/lunch.jpg">
    <meta property="og:title" content="Matt Clare's Lunch Blog" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://mattclare.ca/lunch_blog" />
    <meta property="og:image" content="https://mattclare.ca/lunch_blog/images/lunch.jpg" />
    <meta property="og:site_name" content="Matt Clare's Lunch Blog" />
    <link rel="canonical" href="https://mattclare.ca/lunch_blog/" />
    <link href="bootstrap/css/bootstrap.css" rel="stylesheet">
    <style type="text/css">
      body {
        padding-top: 60px;
        padding-bottom: 40px;
      }
  .hero-unit{
  background: #000 url('images/making_a_pb_b_j.jpg') no-repeat top center;
  color:#FFF;
  text-shadow: 3px 3px 3px #000;
  }
  .span4{
  min-height:400px;
  }
  .lunch {background: #E6E6E6 url('images/lunch.jpg') no-repeat;}
  .lunch-pandemic {background: #E6E6E6 url('images/pandemic-lunch-small.jpg') no-repeat;}
  .span4 h2 {background-color: #DDD;}
  .reflection{margin-top:310px;height:60px;background: #E6E6E6;font-size:125%}
  footer {text-align:center;}
  /*!
 * "Fork me on GitHub" CSS ribbon v0.2.3 | MIT License
 * https://github.com/simonwhitaker/github-fork-ribbon-css
*/.github-fork-ribbon{width:12.1em;height:12.1em;position:absolute;overflow:hidden;top:0;right:0;z-index:9999;pointer-events:none;font-size:13px;text-decoration:none;text-indent:-999999px}.github-fork-ribbon.fixed{position:fixed}.github-fork-ribbon:active,.github-fork-ribbon:hover{background-color:rgba(0,0,0,0)}.github-fork-ribbon:after,.github-fork-ribbon:before{position:absolute;display:block;width:15.38em;height:1.54em;top:3.23em;right:-3.23em;-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box;-webkit-transform:rotate(45deg);-moz-transform:rotate(45deg);-ms-transform:rotate(45deg);-o-transform:rotate(45deg);transform:rotate(45deg)}.github-fork-ribbon:before{content:"";padding:.38em 0;background-color:#a00;background-image:-webkit-gradient(linear,left top,left bottom,from(rgba(0,0,0,0)),to(rgba(0,0,0,.15)));background-image:-webkit-linear-gradient(top,rgba(0,0,0,0),rgba(0,0,0,.15));background-image:-moz-linear-gradient(top,rgba(0,0,0,0),rgba(0,0,0,.15));background-image:-ms-linear-gradient(top,rgba(0,0,0,0),rgba(0,0,0,.15));background-image:-o-linear-gradient(top,rgba(0,0,0,0),rgba(0,0,0,.15));background-image:linear-gradient(to bottom,rgba(0,0,0,0),rgba(0,0,0,.15));-webkit-box-shadow:0 .15em .23em 0 rgba(0,0,0,.5);-moz-box-shadow:0 .15em .23em 0 rgba(0,0,0,.5);box-shadow:0 .15em .23em 0 rgba(0,0,0,.5);pointer-events:auto}.github-fork-ribbon:after{content:attr(data-ribbon);color:#fff;font:700 1em "Helvetica Neue",Helvetica,Arial,sans-serif;line-height:1.54em;text-decoration:none;text-shadow:0 -.08em rgba(0,0,0,.5);text-align:center;text-indent:0;padding:.15em 0;margin:.15em 0;border-width:.08em 0;border-style:dotted;border-color:#fff;border-color:rgba(255,255,255,.7)}.github-fork-ribbon.left-bottom,.github-fork-ribbon.left-top{right:auto;left:0}.github-fork-ribbon.left-bottom,.github-fork-ribbon.right-bottom{top:auto;bottom:0}.github-fork-ribbon.left-bottom:after,.github-fork-ribbon.left-bottom:before,.github-fork-ribbon.left-top:after,.github-fork-ribbon.left-top:before{right:auto;left:-3.23em}.github-fork-ribbon.left-bottom:after,.github-fork-ribbon.left-bottom:before,.github-fork-ribbon.right-bottom:after,.github-fork-ribbon.right-bottom:before{top:auto;bottom:3.23em}.github-fork-ribbon.left-top:after,.github-fork-ribbon.left-top:before,.github-fork-ribbon.right-bottom:after,.github-fork-ribbon.right-bottom:before{-webkit-transform:rotate(-45deg);-moz-transform:rotate(-45deg);-ms-transform:rotate(-45deg);-o-transform:rotate(-45deg);transform:rotate(-45deg)}
/*# sourceMappingURL=gh-fork-ribbon.min.css.map */
    </style>
    <link href="bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
    <link rel="shortcut icon" href="/favicon.ico">
  </head>
  <body>

    <div class="navbar navbar-fixed-top">
      <div class="navbar-inner">
        <div class="container">
          <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </a>
          <a class="brand" href="<?php echo $self; ?>">Lunch Blog</a>

          <div class="nav-collapse">
            <ul class="nav">
              <li class="active"><a href="<?php echo $self; ?>">Home</a></li>
              <li><a href="https://mattclare.ca/blog">mattclare.ca/blog</a></li>
              <li><a href="https://bsky.app/profile/mattclare.bsky.social">@mattclare.bsky.social</a></li>
            </ul>
          </div><!--/.nav-collapse -->
        </div>
      </div>
    </div>

    <div class="container">

      <!-- Main hero unit for a primary marketing message or call to action -->
      <div class="hero-unit">
        <h1>Matt Clare's Lunch Blog</h1>
        <p>There's always interest in what I have for lunch.  I created this blog to share and reflect on what I enjoy for lunch each workday.</p>
      </div>

      <!-- Example row of columns -->
      <div class="row">
<?php
  $j = -1;
  $shown = 0;
  $i = $now;

  while ($shown < $posts_per_page) {
    $dow = (int) date('N', $i); // 1 (Mon) through 7 (Sun)
    if ($dow < 6) { // Workdays only (Mon-Fri)
      mt_srand((int) date('Ymd', $i));

      $t = mt_rand(0, count($descriptors) - 1);
      while ($j === $t) {
        $t = mt_rand(0, count($descriptors) - 1);
      }
      $j = $t;
      $style = $styles[mt_rand(0, count($styles) - 1)];

      echo '<div class="span4';
      if ($i > $pandemic_start && $i < $pandemic_end) {
        if ($i > 1631036467 && ($dow === 2 || $dow === 4)) {
          echo ' lunch';
        } else {
          echo ' lunch-pandemic';
        }
      } else {
        echo ' lunch';
      }

      echo '" style="' . $style . '">
          <h2>' . date('F j, Y', $i) . '</h2>
          <div class="reflection"><strong>' . date('l', $i) . ':</strong> A picture of my lunch from ' . date('l', $i) . '. It was ' . $descriptors[$j] . '.</div>
      </div>';

      $shown++;
    }
    // Step back cleanly by 1 calendar day (DST-safe)
    $i = snap_ts(strtotime('-1 day', $i));
  }

  // Advance past weekend so $older_page_ts lands cleanly on the next Friday
  while ((int) date('N', $i) >= 6) {
    $i = snap_ts(strtotime('-1 day', $i));
  }
  $older_page_ts = $i;
?>
      </div>
      <hr />
      <footer>
        <p>A <a href="https://mattclare.ca">MattClare.ca</a> project. <a class="github-fork-ribbon" href="https://github.com/mclare/lunch_blog" data-ribbon="Fork me on GitHub" title="Fork me on GitHub">Fork me on GitHub</a> You might want to read my non-food blog at <a href="https://mattclare.ca/blog">mattclare.ca/blog</a> or follow me on Bluesky as <a href="https://bsky.app/profile/mattclare.bsky.social">@mattclare.bsky.social</a>.</p>
<?php
  $previous_month = snap_ts(strtotime(date('Y-m-d', $now) . ' last day of previous month'));
  $next_month     = snap_ts(strtotime(date('Y-m-d', $now) . ' first day of next month'));

  $newer_page_ts = $now;
  $steps = 0;
  while ($steps < $posts_per_page) {
    $newer_page_ts = snap_ts(strtotime('+1 day', $newer_page_ts));
    if ((int) date('N', $newer_page_ts) < 6) {
      $steps++;
    }
  }

  echo "<p>";
  echo "<a href=\"{$self}?t={$previous_month}\" class=\"btn btn-primary\" role=\"button\" rel=\"nofollow\">Previous Month</a> ";
  echo "<a href=\"{$self}?t={$older_page_ts}\" class=\"btn btn-primary\" role=\"button\" rel=\"nofollow\">10 Older Posts</a>";

  if ($now < $latest) {
    $newer_href  = ($newer_page_ts >= $latest) ? $self : "{$self}?t={$newer_page_ts}";
    $next_m_href = ($next_month >= $latest)    ? $self : "{$self}?t={$next_month}";

    echo " | <a href=\"{$newer_href}\" class=\"btn btn-primary\" role=\"button\" rel=\"nofollow\">10 Newer Posts</a> ";
    echo "<a href=\"{$next_m_href}\" class=\"btn btn-primary\" role=\"button\" rel=\"nofollow\">Next Month</a>";
  }
  echo "</p>";
?>
      </footer>

    </div> <!-- /container -->
  </body>
</html>