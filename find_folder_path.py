import os

def print_tree(start_path='.', prefix=''):
    files = sorted(os.listdir(start_path))
    entries = [f for f in files if not f.startswith('.')]  # skip hidden files
    total_entries = len(entries)

    for index, entry in enumerate(entries):
        path = os.path.join(start_path, entry)
        connector = '├── ' if index < total_entries - 1 else '└── '
        print(prefix + connector + entry)

        if os.path.isdir(path):
            extension = '│   ' if index < total_entries - 1 else '    '
            print_tree(path, prefix + extension)

if __name__ == '__main__':
    print("Directory structure:")
    print_tree()
