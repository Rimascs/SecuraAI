# -*- coding: utf-8 -*-
"""
SecuraAI - Machine Learning Experiments
Originally developed using Google Colab.
King Khalid University - Graduation Project 2026.
"""

import pandas as pd
import numpy as np
from datetime import datetime
import os





"""**DATASET ANALYSIS**"""

df_train = pd.read_csv('UNSW_NB15_train_filtered_dataset.csv')

#1. BASIC INFORMATION
print("1. BASIC INFORMATION:\n")
print(f"Dataset Shape: {df_train.shape[0]:,} rows × {df_train.shape[1]} columns")
print(f"Total Records: {df_train.shape[0]:,}")
print(f"Total Features: {df_train.shape[1]}")

#2. Data Types
print("2 Data Types Analysis\n")
dtype_counts = df_train.dtypes.value_counts()
for dtype, count in dtype_counts.items():
    print(f"  - {dtype}: {count} columns")

#3. Missing Values
print("3. Missing Values Analysis:\n")
missing_values = df_train.isnull().sum()
missing_values_count = missing_values.sum()
print(f"  - Total Missing Values: {missing_values_count}")

# 4. Duplicate Records
print("4. Duplicate Records Check:\n")
duplicate_records = df_train.duplicated().sum()
print(f"  - Total Duplicate Records: {duplicate_records}")

#5.Category Distribution
print("5. Attack Category Distribution:\n")
attack_dist = df_train['attack_cat'].value_counts()
for attack, count in attack_dist.items():
    percentage = (count / len(df_train)) * 100
    print(f"  - {attack}: {count:,} ({percentage:.2f}%)")

# Visualize attack distribution
import matplotlib.pyplot as plt
plt.figure(figsize=(10, 6))
attack_dist.plot(kind='bar', color=['#00f0ff', '#ff00ff', '#cfd5ff','#ffcc00'])
plt.title('Attack Category Distribution in Filtered Dataset', fontsize=14, fontweight='bold')
plt.xlabel('Attack Category', fontsize=12)
plt.ylabel('Count', fontsize=12)
plt.xticks(rotation=45, ha='right')
plt.grid(axis='y', alpha=0.3)
plt.tight_layout()
plt.show()

# 5. Category Distribution
print("5. Attack Category Distribution:\n")
attack_dist = df_train['attack_cat'].value_counts()


# Visualize attack distribution as Pie Chart
import matplotlib.pyplot as plt

plt.figure(figsize=(5, 5))
plt.pie(
    attack_dist,
    labels=attack_dist.index,
    autopct='%1.1f%%',
    startangle=90
)

plt.title('Attack Category Distribution in Filtered Dataset', fontsize=14, fontweight='bold')
plt.tight_layout()
plt.show()

from sklearn.tree import DecisionTreeClassifier
from sklearn.preprocessing import LabelEncoder
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score, confusion_matrix
import warnings
warnings.filterwarnings('ignore')

# Load training and test datasets
df_train = pd.read_csv('UNSW_NB15_train_filtered_dataset.csv')
df_test = pd.read_csv('UNSW_NB15_test_filtered_dataset.csv')

print(f"Training dataset shape: {df_train.shape}")
print(f"Test dataset shape: {df_test.shape}")

# Prepare features and target
# Drop non-feature columns
columns_to_drop = ['id', 'attack_cat', 'label']
feature_columns = [col for col in df_train.columns if col not in columns_to_drop]

# Separate features and target
X_train = df_train[feature_columns].copy()
y_train = df_train['label'].copy()
X_test = df_test[feature_columns].copy()
y_test = df_test['label'].copy()

print(f"Training features shape: {X_train.shape}")
print(f"Training target shape: {y_train.shape}")
print(f"Test features shape: {X_test.shape}")
print(f"Test target shape: {y_test.shape}")

# Handle categorical variables
# Find columns that contain non-numeric data by checking if conversion to numeric fails
categorical_columns = []

# Check each column for string/non-numeric values
for col in X_train.columns:
    # Try to convert to numeric - if it fails, it's categorical
    try:
        pd.to_numeric(X_train[col], errors='raise')
    except (ValueError, TypeError):
        categorical_columns.append(col)
    else:
        # Also check if column has object dtype or contains string-like values
        if X_train[col].dtype == 'object':
            categorical_columns.append(col)
        # Check for string values even in non-object columns
        elif X_train[col].astype(str).str.contains('[a-zA-Z]', na=False).any():
            categorical_columns.append(col)

print(f"Categorical columns found: {categorical_columns}")

# Encode categorical variables using LabelEncoder with handling for unseen categories
label_encoders = {}
for col in categorical_columns:
    le = LabelEncoder()
    # Fit on training data
    X_train[col] = X_train[col].astype(str)
    le.fit(X_train[col])
    X_train[col] = le.transform(X_train[col])
    X_train[col] = X_train[col].astype(float)  # Convert to float

    # Transform test data, handling unseen categories
    X_test[col] = X_test[col].astype(str)
    # Get all unique values from training set
    train_categories = set(le.classes_)
    # Replace unseen categories in test set with the most common category from training
    most_common = le.classes_[0]  # Use first category as default
    X_test[col] = X_test[col].apply(lambda x: x if x in train_categories else most_common)
    X_test[col] = le.transform(X_test[col])
    X_test[col] = X_test[col].astype(float)  # Convert to float

    label_encoders[col] = le

    # Report any unseen categories
    test_unique = set(df_test[col].astype(str).unique())
    unseen = test_unique - train_categories
    if unseen:
        print(f"  Warning: Column '{col}' has {len(unseen)} unseen category(ies) in test set: {unseen}")
        print(f"           These will be mapped to '{most_common}'")

# Convert all remaining columns to float (they should already be numeric)
for col in X_train.columns:
    if col not in categorical_columns:
        X_train[col] = pd.to_numeric(X_train[col], errors='coerce').fillna(0)
        X_test[col] = pd.to_numeric(X_test[col], errors='coerce').fillna(0)

# Final check - ensure all columns are numeric
X_train = X_train.astype(float)
X_test = X_test.astype(float)

print("\nCategorical encoding completed!")
print(f"Training data types: {X_train.dtypes.value_counts()}")
print(f"Test data types: {X_test.dtypes.value_counts()}")

"""**Decision Tree Classifier**"""

# Train Decision Tree Classifier
print("Training Decision Tree...")
dt_classifier = DecisionTreeClassifier(random_state=42)
dt_classifier.fit(X_train, y_train)
print("Training completed!")

# Make predictions on test set
y_pred = dt_classifier.predict(X_test)
print("Predictions completed!")

# Calculate metrics
accuracy = accuracy_score(y_test, y_pred)
precision = precision_score(y_test, y_pred)
recall = recall_score(y_test, y_pred)
f1 = f1_score(y_test, y_pred)

# Calculate confusion matrix
cm = confusion_matrix(y_test, y_pred)
TN = cm[0][0]  # True Negatives
FP = cm[0][1]  # False Positives
FN = cm[1][0]  # False Negatives
TP = cm[1][1]  # True Positives

# Display results
print("="*60)
print("DECISION TREE RESULTS")
print("="*60)
print(f"\nDecision Tree - Accuracy:  {accuracy:.4f} ({accuracy*100:.2f}%)")
print(f"Decision Tree - Precision: {precision:.4f} ({precision*100:.2f}%)")
print(f"Decision Tree - Recall:    {recall:.4f} ({recall*100:.2f}%)")
print(f"Decision Tree - F1Score:  {f1:.4f} ({f1*100:.2f}%)")
print("\n" + "="*60)
print("CONFUSION MATRIX")
print("="*60)
print(f"\nTP (True Positives):  {TP}")
print(f"FP (False Positives): {FP}")
print(f"TN (True Negatives):  {TN}")
print(f"FN (False Negatives): {FN}")
print("\nConfusion Matrix:")
print(cm)

# Visualize confusion matrix
import seaborn as sns
plt.figure(figsize=(8, 6))
sns.heatmap(cm, annot=True, fmt='d', cmap='Blues',
            xticklabels=['Normal (0)', 'Attack (1)'],
            yticklabels=['Normal (0)', 'Attack (1)'])
plt.title('Decision Tree - Confusion Matrix', fontsize=14, fontweight='bold')
plt.ylabel('Actual', fontsize=12)
plt.xlabel('Predicted', fontsize=12)
plt.tight_layout()
plt.show()

"""**Random Forest Classifier**"""

# Train Random Forest Classifier
from sklearn.ensemble import RandomForestClassifier
print("Training Random Forest...")
rf_classifier = RandomForestClassifier(random_state=42)
rf_classifier.fit(X_train, y_train)
print("Training completed!")

# Make predictions on test set
y_pred_rf = rf_classifier.predict(X_test)
print("Predictions completed!")

# Calculate metrics for Random Forest
accuracy_rf = accuracy_score(y_test, y_pred_rf)
precision_rf = precision_score(y_test, y_pred_rf)
recall_rf = recall_score(y_test, y_pred_rf)
f1_rf = f1_score(y_test, y_pred_rf)

# Calculate confusion matrix
cm_rf = confusion_matrix(y_test, y_pred_rf)
TN_rf = cm_rf[0][0]  # True Negatives
FP_rf = cm_rf[0][1]  # False Positives
FN_rf = cm_rf[1][0]  # False Negatives
TP_rf = cm_rf[1][1]  # True Positives

# Display results
print("="*60)
print("RANDOM FOREST RESULTS")
print("="*60)
print(f"\nRandom Forest - Accuracy:  {accuracy_rf:.4f} ({accuracy_rf*100:.2f}%)")
print(f"Random Forest - Precision: {precision_rf:.4f} ({precision_rf*100:.2f}%)")
print(f"Random Forest - Recall:    {recall_rf:.4f} ({recall_rf*100:.2f}%)")
print(f"Random Forest - F1Score:   {f1_rf:.4f} ({f1_rf*100:.2f}%)")
print("\n" + "="*60)
print("CONFUSION MATRIX")
print("="*60)
print(f"\nTP (True Positives):  {TP_rf}")
print(f"FP (False Positives): {FP_rf}")
print(f"TN (True Negatives):  {TN_rf}")
print(f"FN (False Negatives): {FN_rf}")
print("\nConfusion Matrix:")
print(cm_rf)

# Visualize Random Forest confusion matrix
plt.figure(figsize=(8, 6))
sns.heatmap(cm_rf, annot=True, fmt='d', cmap='Greens',
            xticklabels=['Normal (0)', 'Attack (1)'],
            yticklabels=['Normal (0)', 'Attack (1)'])
plt.title('Random Forest - Confusion Matrix', fontsize=14, fontweight='bold')
plt.ylabel('Actual', fontsize=12)
plt.xlabel('Predicted', fontsize=12)
plt.tight_layout()
plt.show()

"""**Logistic Regression Classifier**"""

from sklearn.linear_model import LogisticRegression
print("Training Logistic Regression...")
lr_classifier = LogisticRegression(random_state=42, max_iter=1000)
lr_classifier.fit(X_train, y_train)
print("Training completed!")

y_pred_lr = lr_classifier.predict(X_test)
print("Predictions completed!")

# Calculate metrics for Logistic Regression
accuracy_lr = accuracy_score(y_test, y_pred_lr)
precision_lr = precision_score(y_test, y_pred_lr)
recall_lr = recall_score(y_test, y_pred_lr)
f1_lr = f1_score(y_test, y_pred_lr)

# Calculate confusion matrix
cm_lr = confusion_matrix(y_test, y_pred_lr)
TN_lr = cm_lr[0][0]  # True Negatives
FP_lr = cm_lr[0][1]  # False Positives
FN_lr = cm_lr[1][0]  # False Negatives
TP_lr = cm_lr[1][1]  # True Positives

# Display results
print("="*60)
print("LOGISTIC REGRESSION RESULTS")
print("="*60)
print(f"\nLogistic Regression - Accuracy:  {accuracy_lr:.4f} ({accuracy_lr*100:.2f}%)")
print(f"Logistic Regression - Precision: {precision_lr:.4f} ({precision_lr*100:.2f}%)")
print(f"Logistic Regression - Recall:    {recall_lr:.4f} ({recall_lr*100:.2f}%)")
print(f"Logistic Regression - F1Score:   {f1_lr:.4f} ({f1_lr*100:.2f}%)")
print("\n" + "="*60)
print("CONFUSION MATRIX")
print("="*60)
print(f"\nTP (True Positives):  {TP_lr}")
print(f"FP (False Positives): {FP_lr}")
print(f"TN (True Negatives):  {TN_lr}")
print(f"FN (False Negatives): {FN_lr}")
print("\nConfusion Matrix:")
print(cm_lr)

# Visualize Logistic Regression confusion matrix
plt.figure(figsize=(8, 6))
sns.heatmap(cm_lr, annot=True, fmt='d', cmap='Oranges',
            xticklabels=['Normal (0)', 'Attack (1)'],
            yticklabels=['Normal (0)', 'Attack (1)'])
plt.title('Logistic Regression - Confusion Matrix', fontsize=14, fontweight='bold')
plt.ylabel('Actual', fontsize=12)
plt.xlabel('Predicted', fontsize=12)
plt.tight_layout()
plt.show()

"""**Comparison table**"""

# Comparison table: Model | Accuracy | Precision | Recall | F1-Score
comparison_table = pd.DataFrame({
    'Model': ['Decision Tree', 'Random Forest', 'Logistic Regression'],
    'Accuracy': [accuracy, accuracy_rf, accuracy_lr],
    'Precision': [precision, precision_rf, precision_lr],
    'Recall': [recall, recall_rf, recall_lr],
    'F1-Score': [f1, f1_rf, f1_lr]
})

# Display table (numeric values)
print("Model Comparison")
print("="*80)
display(comparison_table.round(4))

# Confusion Matrices comparison table: Model | TP | FP | TN | FN
confusion_comparison = pd.DataFrame({
    'Model': ['Decision Tree', 'Random Forest', 'Logistic Regression'],
    'TP': [TP, TP_rf, TP_lr],
    'FP': [FP, FP_rf, FP_lr],
    'TN': [TN, TN_rf, TN_lr],
    'FN': [FN, FN_rf, FN_lr]
})

print("Confusion Matrices Comparison (TP, FP, TN, FN)")
print("="*70)
display(confusion_comparison)

# Performance Chart - Models (Accuracy, Precision, Recall, F1-Score)
performanceChart = comparison_table.set_index('Model')
performanceChart.plot(kind='bar', figsize=(10, 6), width=0.8,
                      color=['#3498db', '#27ae60', '#e67e22', '#9b59b6'],
                      edgecolor='black', linewidth=0.8)
plt.title('Model Performance Chart', fontsize=14, fontweight='bold')
plt.ylabel('Score', fontsize=12)
plt.xlabel('Model', fontsize=12)
plt.xticks(rotation=0)
plt.legend(title='Metric', bbox_to_anchor=(1.02, 1), loc='upper left')
plt.ylim(0, 1.05)
plt.tight_layout()
plt.show()