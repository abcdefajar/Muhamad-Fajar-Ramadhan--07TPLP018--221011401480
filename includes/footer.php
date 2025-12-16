<footer class="footer">
  &copy; <?= date('Y') ?> <strong>Travello Booking System</strong> <span class="tag">@abcdefajar</span>
</footer>

<style>
  .footer {
    text-align: center;
    padding: 10px 0;
    font-size: 13px;
    color: #555;
    background: #f9f9f9;
    width: 100%;
    position: relative;
    bottom: 0;
    box-shadow: 0 -1px 4px rgba(0, 0, 0, 0.05);
  }

  .footer strong {
    color: #333;
  }

  .footer .tag {
    color: #007bff;
  }

  html, body {
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  body > *:not(.footer) {
    flex: 1;
  }
</style>
