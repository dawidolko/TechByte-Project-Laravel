# Writes the INSERT statements of one table from an Excel file.

import pandas as pd


def create_insert_statements(excel_path, table_name):
    df = pd.read_excel(excel_path)

    insert_statements = []

    for index, row in df.iterrows():
        columns = ', '.join([f'"{column}"' for column in row.index])
        values = ', '.join([f"'{str(value).replace("'", "''")}'" if isinstance(value, str) else str(value)
                            for value in row.values])
        statement = f"INSERT INTO {table_name} ({columns}) VALUES ({values});"
        insert_statements.append(statement)

    return insert_statements


excel_path = 'zdjecia.xlsx'
table_name = 'Zdjecia_Produktow'

insert_queries = create_insert_statements(excel_path, table_name)
for query in insert_queries:
    print(query)
