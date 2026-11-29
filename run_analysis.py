# -*- coding: utf-8 -*-
"""
SecuraAI - Web Integration Runner
Outputs a single JSON object to stdout for the dashboard.

Usage (dashboard / default):
    python run_analysis.py <dataset_csv_path>
    Loads one CSV, splits 90% train / 10% test (stratified by label when possible).

Usage (legacy two files):
    python run_analysis.py <train_csv_path> <test_csv_path>
"""

import sys
import json
import warnings
warnings.filterwarnings('ignore')

import pandas as pd
import numpy as np
from sklearn.tree import DecisionTreeClassifier
from sklearn.ensemble import RandomForestClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import LabelEncoder
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score, confusion_matrix


def canonical_attack_category(value):
    """Map dataset attack_cat values to display buckets."""
    if value is None or (isinstance(value, float) and pd.isna(value)):
        return None
    t = str(value).strip().lower()
    if not t or t == 'normal':
        return 'Normal'
    if 'dos' in t:
        return 'DoS'
    if 'exploit' in t:
        return 'Exploits'
    if 'reconnaissance' in t or 'probe' in t:
        return 'Reconnaissance'
    return None


def load_train_test_from_single_csv(path):
    """Read one CSV and split into 90% train / 10% test."""
    df_full = pd.read_csv(path)
    n = len(df_full)
    if n < 2:
        return None, None, "Dataset must contain at least 2 rows for train/test split."

    if 'label' not in df_full.columns:
        return None, None, "Dataset must contain a 'label' column (0/1 for binary classification)."

    indices = np.arange(n)
    y_full = df_full['label']
    stratify = None
    if y_full.nunique() >= 2:
        counts = y_full.value_counts()
        # Stratify only if each class has enough samples for a 90/10 split
        if counts.min() >= 2:
            stratify = y_full

    try:
        train_idx, test_idx = train_test_split(
            indices,
            test_size=0.1,
            random_state=42,
            stratify=stratify,
        )
    except ValueError:
        train_idx, test_idx = train_test_split(
            indices,
            test_size=0.1,
            random_state=42,
            stratify=None,
        )

    df_train = df_full.iloc[train_idx].reset_index(drop=True)
    df_test = df_full.iloc[test_idx].reset_index(drop=True)
    return df_train, df_test, None


def run_models(df_train, df_test):
    """Build features, train models, return results dict or error dict."""
    optional_drops = ['id', 'attack_cat', 'label']
    columns_to_drop = [c for c in optional_drops if c in df_train.columns]
    if 'label' not in df_train.columns:
        return {"error": "Dataset must contain a 'label' column (0/1 for binary classification)."}

    feature_columns = [col for col in df_train.columns if col not in columns_to_drop]
    X_train = df_train[feature_columns].copy()
    y_train = df_train['label'].copy()
    X_test = df_test[feature_columns].copy()
    y_test = df_test['label'].copy()

    categorical_columns = []
    for col in X_train.columns:
        try:
            pd.to_numeric(X_train[col], errors='raise')
        except (ValueError, TypeError):
            categorical_columns.append(col)
        else:
            if X_train[col].dtype == 'object':
                categorical_columns.append(col)
            elif X_train[col].astype(str).str.contains('[a-zA-Z]', na=False).any():
                categorical_columns.append(col)

    for col in categorical_columns:
        le = LabelEncoder()
        X_train[col] = X_train[col].astype(str)
        le.fit(X_train[col])
        X_train[col] = le.transform(X_train[col])
        X_train[col] = X_train[col].astype(float)

        X_test[col] = X_test[col].astype(str)
        train_categories = set(le.classes_)
        most_common = le.classes_[0]
        X_test[col] = X_test[col].apply(lambda x: x if x in train_categories else most_common)
        X_test[col] = le.transform(X_test[col])
        X_test[col] = X_test[col].astype(float)

    for col in X_train.columns:
        if col not in categorical_columns:
            X_train[col] = pd.to_numeric(X_train[col], errors='coerce').fillna(0)
            X_test[col] = pd.to_numeric(X_test[col], errors='coerce').fillna(0)

    X_train = X_train.astype(float)
    X_test = X_test.astype(float)
    X_test = X_test.reindex(columns=X_train.columns, fill_value=0)

    results = {"metrics": {}, "predictions": {}}

    # Decision Tree
    dt_classifier = DecisionTreeClassifier(random_state=42)
    dt_classifier.fit(X_train, y_train)
    y_pred_dt = dt_classifier.predict(X_test)
    acc_dt = accuracy_score(y_test, y_pred_dt)
    prec_dt = precision_score(y_test, y_pred_dt, zero_division=0)
    rec_dt = recall_score(y_test, y_pred_dt, zero_division=0)
    f1_dt = f1_score(y_test, y_pred_dt, zero_division=0)
    cm_dt = confusion_matrix(y_test, y_pred_dt)
    tn_dt = int(cm_dt[0][0]) if cm_dt.shape[0] > 0 and cm_dt.shape[1] > 0 else 0
    fp_dt = int(cm_dt[0][1]) if cm_dt.shape[0] > 0 and cm_dt.shape[1] > 1 else 0
    fn_dt = int(cm_dt[1][0]) if cm_dt.shape[0] > 1 and cm_dt.shape[1] > 0 else 0
    tp_dt = int(cm_dt[1][1]) if cm_dt.shape[0] > 1 and cm_dt.shape[1] > 1 else 0

    results["metrics"]["Decision Tree"] = {
        "accuracy": round(float(acc_dt), 4),
        "precision": round(float(prec_dt), 4),
        "recall": round(float(rec_dt), 4),
        "f1Score": round(float(f1_dt), 4),
        "confusion": {"TP": tp_dt, "FP": fp_dt, "TN": tn_dt, "FN": fn_dt}
    }

    # Random Forest
    rf_classifier = RandomForestClassifier(random_state=42)
    rf_classifier.fit(X_train, y_train)
    y_pred_rf = rf_classifier.predict(X_test)
    acc_rf = accuracy_score(y_test, y_pred_rf)
    prec_rf = precision_score(y_test, y_pred_rf, zero_division=0)
    rec_rf = recall_score(y_test, y_pred_rf, zero_division=0)
    f1_rf = f1_score(y_test, y_pred_rf, zero_division=0)
    cm_rf = confusion_matrix(y_test, y_pred_rf)
    tn_rf = int(cm_rf[0][0]) if cm_rf.shape[0] > 0 else 0
    fp_rf = int(cm_rf[0][1]) if cm_rf.shape[0] > 0 and cm_rf.shape[1] > 1 else 0
    fn_rf = int(cm_rf[1][0]) if cm_rf.shape[0] > 1 else 0
    tp_rf = int(cm_rf[1][1]) if cm_rf.shape[0] > 1 and cm_rf.shape[1] > 1 else 0

    results["metrics"]["Random Forest"] = {
        "accuracy": round(float(acc_rf), 4),
        "precision": round(float(prec_rf), 4),
        "recall": round(float(rec_rf), 4),
        "f1Score": round(float(f1_rf), 4),
        "confusion": {"TP": tp_rf, "FP": fp_rf, "TN": tn_rf, "FN": fn_rf}
    }

    # Logistic Regression
    lr_classifier = LogisticRegression(random_state=42, max_iter=1000)
    lr_classifier.fit(X_train, y_train)
    y_pred_lr = lr_classifier.predict(X_test)
    acc_lr = accuracy_score(y_test, y_pred_lr)
    prec_lr = precision_score(y_test, y_pred_lr, zero_division=0)
    rec_lr = recall_score(y_test, y_pred_lr, zero_division=0)
    f1_lr = f1_score(y_test, y_pred_lr, zero_division=0)
    cm_lr = confusion_matrix(y_test, y_pred_lr)
    tn_lr = int(cm_lr[0][0]) if cm_lr.shape[0] > 0 else 0
    fp_lr = int(cm_lr[0][1]) if cm_lr.shape[0] > 0 and cm_lr.shape[1] > 1 else 0
    fn_lr = int(cm_lr[1][0]) if cm_lr.shape[0] > 1 else 0
    tp_lr = int(cm_lr[1][1]) if cm_lr.shape[0] > 1 and cm_lr.shape[1] > 1 else 0

    results["metrics"]["Logistic Regression"] = {
        "accuracy": round(float(acc_lr), 4),
        "precision": round(float(prec_lr), 4),
        "recall": round(float(rec_lr), 4),
        "f1Score": round(float(f1_lr), 4),
        "confusion": {"TP": tp_lr, "FP": fp_lr, "TN": tn_lr, "FN": fn_lr}
    }

    pred_normal = int(np.sum(y_pred_rf == 0))
    pred_attack = int(np.sum(y_pred_rf == 1))
    results["predictions"] = {
        "Normal": pred_normal,
        "Attack": pred_attack,
        "DoS": 0,
        "Exploits": 0,
        "Reconnaissance": 0,
    }

    # Among test rows predicted as Attack: split by ground-truth attack_cat (UNSW-NB15 style)
    type_keys = ("DoS", "Exploits", "Reconnaissance")
    if "attack_cat" in df_test.columns:
        at_series = df_test["attack_cat"]
        for i in range(len(df_test)):
            if int(y_pred_rf[i]) != 1:
                continue
            bucket = canonical_attack_category(at_series.iloc[i])
            if bucket in type_keys:
                results["predictions"][bucket] += 1
            # Rows not mapped to DoS/Exploits/Reconnaissance are omitted from the public breakdown

    results["predictions_meta"] = {
        "attack_types_from_column": "attack_cat" in df_test.columns,
        "attack_type_note": (
            "DoS, Exploits, and Reconnaissance counts are predicted-attack test rows whose "
            "attack_cat matches that category."
            if "attack_cat" in df_test.columns
            else "Add an attack_cat column (e.g. Normal, DoS, Exploits, Reconnaissance) for per-type counts."
        ),
    }

    return results


def main():
    if len(sys.argv) == 2:
        dataset_path = sys.argv[1]
        try:
            df_train, df_test, err = load_train_test_from_single_csv(dataset_path)
        except Exception as e:
            print(json.dumps({"error": f"Failed to load CSV: {str(e)}"}))
            sys.exit(1)
        if err:
            print(json.dumps({"error": err}))
            sys.exit(1)
    elif len(sys.argv) == 3:
        train_path = sys.argv[1]
        test_path = sys.argv[2]
        try:
            df_train = pd.read_csv(train_path)
            df_test = pd.read_csv(test_path)
        except Exception as e:
            print(json.dumps({"error": f"Failed to load CSV: {str(e)}"}))
            sys.exit(1)
    else:
        err = {
            "error": "Usage: python run_analysis.py <dataset_csv_path>   OR   python run_analysis.py <train_csv> <test_csv>"
        }
        print(json.dumps(err))
        sys.exit(1)

    out = run_models(df_train, df_test)
    if "error" in out:
        print(json.dumps(out))
        sys.exit(1)
    print(json.dumps(out))


if __name__ == "__main__":
    main()
