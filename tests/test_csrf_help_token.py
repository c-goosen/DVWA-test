import re


def test_csrf_help_does_not_hardcode_session_token():
    """
    Regression test for gitleaks:0ba7f41e4aed657b68c19d3b.

    The CSRF help page used to include a real-looking session token in a
    sample request. That made it easy to mistake for a hardcoded secret and
    triggered a secret scanner. Make sure the example now uses a placeholder.
    """
    with open("vulnerabilities/csrf/help/help.php", encoding="utf-8") as f:
        content = f.read()

    # A 32-character hex string next to the user-token header is the pattern
    # the secret scanner flagged.
    pattern = re.compile(
        r"user-token\s*:\s*[a-f0-9]{32}",
        re.IGNORECASE,
    )
    assert not pattern.search(content), (
        "CSRF help page still contains a hard-coded user-token example"
    )

    # The placeholder we introduced should be present.
    assert "<your_session_token>" in content