import joblib

# Step 3.1: Load model and vectorizer
classifier = joblib.load("classifier_model.pkl")
vectorizer = joblib.load("vectorizer.pkl")

# Step 3.2: Prediction function
def classify_domain(domain):
    features = vectorizer.transform([domain])
    prediction = classifier.predict(features)[0]
    return prediction

# Step 3.3: Test it out
if __name__ == "__main__":
    test_domains = [
        "openai.com",
        "stanford.edu",
        "reddit.com",
        "springer.com",
        "youtube.com",
        "sciencedirect.com"
    ]
    
    for domain in test_domains:
        result = classify_domain(domain)
        print(f"{domain} → {result}")
