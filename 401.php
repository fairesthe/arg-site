<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>401 Unauthorized | Sibiliant Technologies</title>
    <link rel="icon" type="image/png" href="/icons/sibiliant-16x.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/98.css@0.1.21/dist/98.css"
    />
    <link rel="stylesheet" href="site.css" />
  </head>
  <body class="page-home">
    <?php include __DIR__ . '/includes/banner.php'; ?>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main>
      <article class="home-block">
        <h2>401 &mdash; Unauthorized</h2>
        <p>
          Access to this Sibiliant Technologies resource requires valid internal credentials or
          has been restricted by system administration.
        </p>
        <p>
          Return to <a href="index.html">Home</a> or <a href="contact.html">Contact</a>.
        </p>
      </article>
      <div style="background:#000000;color:#f5c518;border:2px solid #f5c518;padding:12px 14px;margin-top:16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;">
        <strong>POACHER NOTE:</strong> This endpoint used to be reachable or referenced on the
        public site before Sibiliant started locking pages down. We may be able to crack into additional edge servers eventually.
      </div>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
  </body>
</html>
