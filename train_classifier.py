from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
import joblib

# Sample training data (from Step 1)
domains = [
    "harvard.edu", "mit.edu", "plos.org", "coursera.org", "edx.org", "khanacademy.org",
    "tiktok.com", "facebook.com", "netflix.com", "espn.com", "instagram.com", "steamcommunity.com"
]

labels = [
    "academic", "academic", "academic", "academic", "academic", "academic",
    "non-academic", "non-academic", "non-academic", "non-academic", "non-academic", "non-academic"
]

# Step 2.1: Vectorize domains using character n-grams
vectorizer = TfidfVectorizer(analyzer='char_wb', ngram_range=(2, 4))
X = vectorizer.fit_transform(domains)

# Step 2.2: Train Naive Bayes classifier
classifier = MultinomialNB()
classifier.fit(X, labels)

# Step 2.3: Save the model and vectorizer
joblib.dump(classifier, "classifier_model.pkl")
joblib.dump(vectorizer, "vectorizer.pkl")

print("✅ Classifier and vectorizer trained and saved.")
