from mitmproxy import http
import mysql.connector

# Database connection setup
db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="@11Jogan",  # Replace with your actual password
    database="dns_filtering"  # Replace with your actual database name
)

cursor = db.cursor(dictionary=True)

# AI classifier
def classify_domain(domain):
    # Dummy AI classifier, replace with your actual logic
    academic_domains = ["harvard.edu", "mit.edu"]
    return domain in academic_domains

# Function to check if the domain is blocked from the database
def is_domain_blocked(domain):
    cursor.execute("""
        SELECT domain FROM blocked_domains WHERE domain = %s
    """, (domain,))
    result = cursor.fetchone()
    return result is not None

def response(flow: http.HTTPFlow) -> None:
    host = flow.request.pretty_host

    # Inject JS into the page content if it's YouTube
    if "youtube.com" in host:
        # Inject JavaScript to hide non-academic content
        script = """
            (function() {
                // Example: Hiding the comments section on YouTube
                var commentSection = document.getElementById("comments");
                if (commentSection) {
                    commentSection.style.display = "none";
                }

                // Example: Hide suggested videos (non-academic content)
                var suggestedVideos = document.getElementById("related");
                if (suggestedVideos) {
                    suggestedVideos.style.display = "none";
                }
            })();
        """

        # Modify the response body by injecting the JS into it
        flow.response.content = flow.response.content.replace(
            b"</body>",
            f"<script>{script}</script></body>".encode()
        )

    # Check if the domain is blocked in database or via AI classifier
    elif is_domain_blocked(host) or not classify_domain(host):
        flow.response = http.Response.make(
            403,  # HTTP Status code (403 - Forbidden)
            b"Access to this site is blocked due to its non-academic content.",
            {"Content-Type": "text/html"}
        )
        print(f"Blocked: {host}")
