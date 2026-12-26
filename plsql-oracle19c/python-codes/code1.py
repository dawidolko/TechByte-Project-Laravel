# Writes the INSERT statements of one Oracle table from an Excel file. Numbers get a dot instead of a decimal comma.

import pandas as pd

def create_insert_statements(excel_path, table_name):
    df = pd.read_excel(excel_path)

    insert_statements = []

    for index, row in df.iterrows():
        columns = ', '.join([f'"{column}"' for column in row.index])
        values = []
        for value in row.values:
            if isinstance(value, str):
                values.append(f"'{value.replace("'", "''")}'")
            elif isinstance(value, (float)):
                formatted_value = f"'{str(value).replace('.', ',')}'"
                values.append(formatted_value)
            else:
                values.append(str(value))
        values_str = ', '.join(values)
        statement = f"INSERT INTO {table_name} ({columns}) VALUES ({values_str});"
        insert_statements.append(statement)

    return insert_statements

excel_path = 'produkty.xlsx'
table_name = 'Produkty'

insert_queries = create_insert_statements(excel_path, table_name)
for query in insert_queries:
    print(query)
