"""
Dataset Filtering and Analysis Script
Filters UNSW_NB15_training-set.csv to keep only DoS, Exploits, and Reconnaissance attack types
"""

import pandas as pd
import numpy as np
import os
from datetime import datetime

# Configuration
INPUT_FILE = 'UNSW_NB15_training-set.csv'
OUTPUT_FILE = 'UNSW_NB15_filtered_dataset.csv'
ANALYSIS_REPORT = 'dataset_analysis_report.txt'

print("=" * 80)
print("DATASET FILTERING AND ANALYSIS")
print("=" * 80)
print(f"Start Time: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}\n")

# ============================================================================
# STAGE 1: LOAD ORIGINAL DATASET
# ============================================================================
print("STAGE 1: Loading Original Dataset")
print("-" * 80)

try:
    print(f"Reading file: {INPUT_FILE}")
    df_original = pd.read_csv(INPUT_FILE)
    print(f"✓ Successfully loaded dataset")
    print(f"  - Original shape: {df_original.shape[0]:,} rows × {df_original.shape[1]} columns")
    print(f"  - Memory usage: {df_original.memory_usage(deep=True).sum() / 1024**2:.2f} MB")
    
    # Check if attack_cat column exists
    if 'attack_cat' not in df_original.columns:
        print("\n⚠ WARNING: 'attack_cat' column not found!")
        print("Available columns:", list(df_original.columns)[:10])
        raise ValueError("attack_cat column not found in dataset")
    
    # Display unique attack categories
    unique_attacks = df_original['attack_cat'].value_counts()
    print(f"\n  - Unique attack categories: {df_original['attack_cat'].nunique()}")
    print(f"  - Attack category distribution:")
    for attack, count in unique_attacks.items():
        percentage = (count / len(df_original)) * 100
        print(f"    • {attack}: {count:,} ({percentage:.2f}%)")
    
except FileNotFoundError:
    print(f"✗ ERROR: File '{INPUT_FILE}' not found!")
    exit(1)
except Exception as e:
    print(f"✗ ERROR: {str(e)}")
    exit(1)

print("\n" + "=" * 80)

# ============================================================================
# STAGE 2: FILTER DATASET
# ============================================================================
print("\nSTAGE 2: Filtering Dataset")
print("-" * 80)

# Target attack categories
target_categories = ['DoS', 'Exploits', 'Reconnaissance']
print(f"Target attack categories: {', '.join(target_categories)}")

# Filter the dataset
print("\nFiltering rows...")
df_filtered = df_original[df_original['attack_cat'].isin(target_categories)].copy()

print(f"✓ Filtering completed")
print(f"  - Filtered shape: {df_filtered.shape[0]:,} rows × {df_filtered.shape[1]} columns")
print(f"  - Rows removed: {df_original.shape[0] - df_filtered.shape[0]:,} ({(1 - df_filtered.shape[0]/df_original.shape[0])*100:.2f}%)")
print(f"  - Rows kept: {df_filtered.shape[0]:,} ({df_filtered.shape[0]/df_original.shape[0]*100:.2f}%)")

# Display distribution of filtered categories
print(f"\n  - Filtered attack category distribution:")
filtered_distribution = df_filtered['attack_cat'].value_counts()
for attack, count in filtered_distribution.items():
    percentage = (count / len(df_filtered)) * 100
    print(f"    • {attack}: {count:,} ({percentage:.2f}%)")

print("\n" + "=" * 80)

# ============================================================================
# STAGE 3: SAVE FILTERED DATASET
# ============================================================================
print("\nSTAGE 3: Saving Filtered Dataset")
print("-" * 80)

try:
    print(f"Saving to: {OUTPUT_FILE}")
    df_filtered.to_csv(OUTPUT_FILE, index=False)
    file_size = os.path.getsize(OUTPUT_FILE) / 1024**2
    print(f"✓ Successfully saved filtered dataset")
    print(f"  - File size: {file_size:.2f} MB")
    print(f"  - Total records: {len(df_filtered):,}")
    
except Exception as e:
    print(f"✗ ERROR saving file: {str(e)}")
    exit(1)

print("\n" + "=" * 80)

# ============================================================================
# STAGE 4: DATASET ANALYSIS
# ============================================================================
print("\nSTAGE 4: Dataset Analysis")
print("-" * 80)

analysis_results = []

# 4.1 Basic Information
print("\n4.1 Basic Dataset Information")
print("-" * 40)
analysis_results.append("=" * 80)
analysis_results.append("DATASET ANALYSIS REPORT")
analysis_results.append("=" * 80)
analysis_results.append(f"Generated: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}")
analysis_results.append(f"Source: {INPUT_FILE}")
analysis_results.append(f"Filtered Dataset: {OUTPUT_FILE}")
analysis_results.append("")

analysis_results.append("1. BASIC INFORMATION")
analysis_results.append("-" * 80)
analysis_results.append(f"Dataset Shape: {df_filtered.shape[0]:,} rows × {df_filtered.shape[1]} columns")
analysis_results.append(f"Total Records: {df_filtered.shape[0]:,}")
analysis_results.append(f"Total Features: {df_filtered.shape[1]}")
analysis_results.append(f"Memory Usage: {df_filtered.memory_usage(deep=True).sum() / 1024**2:.2f} MB")
analysis_results.append("")

print(f"  - Shape: {df_filtered.shape[0]:,} rows × {df_filtered.shape[1]} columns")
print(f"  - Memory: {df_filtered.memory_usage(deep=True).sum() / 1024**2:.2f} MB")

# 4.2 Data Types
print("\n4.2 Data Types Analysis")
print("-" * 40)
analysis_results.append("2. DATA TYPES")
analysis_results.append("-" * 80)
dtype_counts = df_filtered.dtypes.value_counts()
for dtype, count in dtype_counts.items():
    analysis_results.append(f"{dtype}: {count} columns")
    print(f"  - {dtype}: {count} columns")
analysis_results.append("")

# 4.3 Missing Values
print("\n4.3 Missing Values Analysis")
print("-" * 40)
analysis_results.append("3. MISSING VALUES")
analysis_results.append("-" * 80)
missing_values = df_filtered.isnull().sum()
missing_percentage = (missing_values / len(df_filtered)) * 100
missing_data = pd.DataFrame({
    'Column': missing_values.index,
    'Missing Count': missing_values.values,
    'Percentage': missing_percentage.values
})
missing_data = missing_data[missing_data['Missing Count'] > 0].sort_values('Missing Count', ascending=False)

if len(missing_data) > 0:
    print(f"  - Columns with missing values: {len(missing_data)}")
    analysis_results.append(f"Total columns with missing values: {len(missing_data)}")
    analysis_results.append("")
    for idx, row in missing_data.head(10).iterrows():
        analysis_results.append(f"  {row['Column']}: {row['Missing Count']:,} ({row['Percentage']:.2f}%)")
        print(f"    • {row['Column']}: {row['Missing Count']:,} ({row['Percentage']:.2f}%)")
    if len(missing_data) > 10:
        analysis_results.append(f"  ... and {len(missing_data) - 10} more columns")
else:
    print("  - No missing values found")
    analysis_results.append("No missing values in the dataset")
analysis_results.append("")

# 4.4 Attack Category Distribution
print("\n4.4 Attack Category Distribution")
print("-" * 40)
analysis_results.append("4. ATTACK CATEGORY DISTRIBUTION")
analysis_results.append("-" * 80)
attack_dist = df_filtered['attack_cat'].value_counts()
total = len(df_filtered)
for attack, count in attack_dist.items():
    percentage = (count / total) * 100
    analysis_results.append(f"  {attack}: {count:,} ({percentage:.2f}%)")
    print(f"  - {attack}: {count:,} ({percentage:.2f}%)")
analysis_results.append("")

# 4.5 Statistical Summary
print("\n4.5 Statistical Summary (Numeric Columns)")
print("-" * 40)
analysis_results.append("5. STATISTICAL SUMMARY")
analysis_results.append("-" * 80)
numeric_cols = df_filtered.select_dtypes(include=[np.number]).columns
analysis_results.append(f"Total numeric columns: {len(numeric_cols)}")
analysis_results.append("")

if len(numeric_cols) > 0:
    stats_summary = df_filtered[numeric_cols].describe()
    analysis_results.append("Key Statistics (showing first 10 numeric columns):")
    for col in numeric_cols[:10]:
        col_stats = df_filtered[col].describe()
        analysis_results.append(f"\n  {col}:")
        analysis_results.append(f"    Count: {col_stats['count']:,.0f}")
        analysis_results.append(f"    Mean: {col_stats['mean']:.4f}")
        analysis_results.append(f"    Std: {col_stats['std']:.4f}")
        analysis_results.append(f"    Min: {col_stats['min']:.4f}")
        analysis_results.append(f"    25%: {col_stats['25%']:.4f}")
        analysis_results.append(f"    50%: {col_stats['50%']:.4f}")
        analysis_results.append(f"    75%: {col_stats['75%']:.4f}")
        analysis_results.append(f"    Max: {col_stats['max']:.4f}")
    print(f"  - Analyzed {len(numeric_cols)} numeric columns")
    if len(numeric_cols) > 10:
        print(f"  - Showing statistics for first 10 columns")
        analysis_results.append(f"\n  ... and {len(numeric_cols) - 10} more numeric columns")
else:
    print("  - No numeric columns found")
    analysis_results.append("No numeric columns in the dataset")
analysis_results.append("")

# 4.6 Categorical Columns Analysis
print("\n4.6 Categorical Columns Analysis")
print("-" * 40)
analysis_results.append("6. CATEGORICAL COLUMNS")
analysis_results.append("-" * 80)
categorical_cols = df_filtered.select_dtypes(include=['object']).columns
analysis_results.append(f"Total categorical columns: {len(categorical_cols)}")
analysis_results.append("")

if len(categorical_cols) > 0:
    for col in categorical_cols[:5]:
        unique_count = df_filtered[col].nunique()
        analysis_results.append(f"  {col}:")
        analysis_results.append(f"    Unique values: {unique_count}")
        if unique_count <= 20:
            value_counts = df_filtered[col].value_counts().head(10)
            for val, count in value_counts.items():
                percentage = (count / len(df_filtered)) * 100
                analysis_results.append(f"      {val}: {count:,} ({percentage:.2f}%)")
        else:
            top_values = df_filtered[col].value_counts().head(5)
            analysis_results.append(f"    Top 5 values:")
            for val, count in top_values.items():
                percentage = (count / len(df_filtered)) * 100
                analysis_results.append(f"      {val}: {count:,} ({percentage:.2f}%)")
        analysis_results.append("")
    print(f"  - Analyzed {len(categorical_cols)} categorical columns")
    if len(categorical_cols) > 5:
        print(f"  - Showing details for first 5 columns")
        analysis_results.append(f"  ... and {len(categorical_cols) - 5} more categorical columns")
else:
    print("  - No categorical columns found")
    analysis_results.append("No categorical columns in the dataset")
analysis_results.append("")

# 4.7 Duplicate Records
print("\n4.7 Duplicate Records Check")
print("-" * 40)
analysis_results.append("7. DUPLICATE RECORDS")
analysis_results.append("-" * 80)
duplicate_count = df_filtered.duplicated().sum()
if duplicate_count > 0:
    duplicate_percentage = (duplicate_count / len(df_filtered)) * 100
    analysis_results.append(f"Total duplicate rows: {duplicate_count:,} ({duplicate_percentage:.2f}%)")
    print(f"  - Duplicate rows: {duplicate_count:,} ({duplicate_percentage:.2f}%)")
else:
    analysis_results.append("No duplicate rows found")
    print("  - No duplicate rows found")
analysis_results.append("")

# 4.8 Data Quality Summary
print("\n4.8 Data Quality Summary")
print("-" * 40)
analysis_results.append("8. DATA QUALITY SUMMARY")
analysis_results.append("-" * 80)
total_cells = df_filtered.shape[0] * df_filtered.shape[1]
missing_cells = df_filtered.isnull().sum().sum()
complete_cells = total_cells - missing_cells
completeness = (complete_cells / total_cells) * 100

analysis_results.append(f"Total cells: {total_cells:,}")
analysis_results.append(f"Complete cells: {complete_cells:,}")
analysis_results.append(f"Missing cells: {missing_cells:,}")
analysis_results.append(f"Data completeness: {completeness:.2f}%")
analysis_results.append("")

print(f"  - Data completeness: {completeness:.2f}%")
print(f"  - Total cells: {total_cells:,}")
print(f"  - Missing cells: {missing_cells:,}")

# ============================================================================
# STAGE 5: SAVE ANALYSIS REPORT
# ============================================================================
print("\n" + "=" * 80)
print("\nSTAGE 5: Saving Analysis Report")
print("-" * 80)

try:
    with open(ANALYSIS_REPORT, 'w', encoding='utf-8') as f:
        f.write('\n'.join(analysis_results))
    print(f"✓ Analysis report saved to: {ANALYSIS_REPORT}")
except Exception as e:
    print(f"✗ ERROR saving report: {str(e)}")

print("\n" + "=" * 80)
print("ANALYSIS COMPLETE")
print("=" * 80)
print(f"End Time: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}")
print(f"\nOutput Files:")
print(f"  1. Filtered Dataset: {OUTPUT_FILE}")
print(f"  2. Analysis Report: {ANALYSIS_REPORT}")
print("=" * 80)




