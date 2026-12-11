import tkinter as tk
from logic import decide
from output import parse_input


def main():
    root = tk.Tk()
    root.title('StockCheck | Code-based')
    root.geometry('680x470')
    root.configure(bg='#f1f5f9')
    panel = tk.Frame(root, bg='white', padx=38, pady=28)
    panel.pack(fill='both', expand=True, padx=30, pady=25)
    tk.Label(panel, text='STOCKCHECK  /  CODE', font=('Arial', 12, 'bold'), fg='#0f766e', bg='white').pack(anchor='w')
    tk.Label(panel, text='Check stock availability', font=('Arial', 25, 'bold'), fg='#172b42', bg='white').pack(anchor='w', pady=(8,12))
    tk.Label(panel, text='Fictional inventory • read-only • units 1–100', font=('Arial', 12), bg='white', fg='#475569').pack(anchor='w')
    inputs=[]
    for name, initial in [('Requested units', '5'), ('Available stock', '12')]:
        row=tk.Frame(panel,bg='white'); row.pack(fill='x',pady=(14,0))
        tk.Label(row,text=name,font=('Arial',13),bg='white',fg='#172b42',width=19,anchor='w').pack(side='left')
        entry=tk.Entry(row,font=('Arial',15),width=15); entry.insert(0,initial); entry.pack(side='left'); inputs.append(entry)
    result=tk.StringVar(value='Choose Check to evaluate')
    def check():
        result.set(decide(*(parse_input(e.get()) for e in inputs)))
    tk.Button(panel,text='Check availability',command=check,font=('Arial',13,'bold'),bg='#0f766e',fg='white',activebackground='#115e59',activeforeground='white',padx=14,pady=7).pack(anchor='w',pady=22)
    tk.Label(panel,textvariable=result,font=('Arial',20,'bold'),bg='#dff4ee',fg='#115e59',padx=18,pady=14).pack(fill='x')
    root.mainloop()


if __name__ == '__main__':
    main()
