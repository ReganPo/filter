import socket
import mysql.connector
from dnslib import DNSRecord, RR, QTYPE, RCODE

# DB connection setup
db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="@11Jogan",
    database="dns_filtering"
)
cursor = db.cursor(dictionary=True)

# DNS server settings
UDP_IP = "127.0.0.1"
UDP_PORT = 53

# Upstream DNS (Cloudflare)
UPSTREAM_DNS = ("1.1.1.1", 53)

def is_domain_blocked(domain):
    # Check the exact domain only if its category is active
    cursor.execute("""
        SELECT d.domain
        FROM blocked_domains d
        JOIN categories c ON d.category_id = c.id
        WHERE c.status = 'active' AND d.domain = %s
    """, (domain,))
    result = cursor.fetchone()
    if result:
        print(f"Domain blocked: {domain}")
        return True

    # Check subdomains (without checking category status — OPTIONAL: can be refined)
    parts = domain.split('.')
    for i in range(1, len(parts)):
        subdomain = ".".join(parts[i:])
        cursor.execute("""
            SELECT d.domain
            FROM blocked_domains d
            JOIN categories c ON d.category_id = c.id
            WHERE c.status = 'active' AND d.domain = %s
        """, (subdomain,))
        if cursor.fetchone():
            print(f"Subdomain blocked: {subdomain}")
            return True

    return False

def forward_to_upstream(data):
    with socket.socket(socket.AF_INET, socket.SOCK_DGRAM) as upstream_sock:
        upstream_sock.settimeout(2)
        try:
            upstream_sock.sendto(data, UPSTREAM_DNS)
            response_data, _ = upstream_sock.recvfrom(512)
            return response_data
        except socket.timeout:
            print("[ERROR] Upstream DNS timeout.")
            return None
        except Exception as e:
            print(f"[ERROR] Forwarding failed: {e}")
            return None

def handle_dns_request(data, addr):
    try:
        request = DNSRecord.parse(data)
        qname = str(request.q.qname).rstrip('.')

        print(f"[QUERY] {qname}")

        if is_domain_blocked(qname):
            print(f"[BLOCKED] {qname}")
            response = request.reply()
            response.header.rcode = RCODE.NXDOMAIN
            sock.sendto(response.pack(), addr)
        else:
            print(f"[ALLOWED] Forwarding {qname} to upstream...")
            upstream_response = forward_to_upstream(data)
            if upstream_response:
                sock.sendto(upstream_response, addr)
            else:
                response = request.reply()
                response.header.rcode = RCODE.SERVFAIL
                sock.sendto(response.pack(), addr)

    except Exception as e:
        print(f"[ERROR] Failed to process DNS request: {e}")

# Main socket setup
sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
sock.bind(('0.0.0.0', 53))
print(f"DNS server running at {UDP_IP}:{UDP_PORT}...")

while True:
    try:
        data, addr = sock.recvfrom(512)
        handle_dns_request(data, addr)
    except ConnectionResetError:
        print("[ERROR] Connection reset by remote host. Skipping this request.")
        continue
    except Exception as e:
        print(f"[ERROR] Unexpected server error: {e}")
        continue

