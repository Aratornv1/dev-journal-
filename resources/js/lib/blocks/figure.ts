// Puts an empty figure where a code block was
export const replaceWithFigure = (code: HTMLElement): HTMLElement => {
    const figure = document.createElement('figure');
    figure.className = 'article-figure';
    (code.parentElement ?? code).replaceWith(figure);

    return figure;
};

export const showProblem = (figure: HTMLElement, message: string) => {
    figure.textContent = message;
    figure.setAttribute('role', 'alert');
};
