import { useState } from 'react';
import { motion } from 'framer-motion';
import { Plus } from 'lucide-react';
import { cn } from '../../lib/utils';

interface FAQItemProps {
    question: string;
    answer: string;
}

export const FAQItem = ({ question, answer }: FAQItemProps) => {
    const [isOpen, setIsOpen] = useState(false);

    return (
        <motion.div
            animate={isOpen ? "open" : "closed"}
            className={cn(
                "rounded-xl border transition-colors",
                isOpen ? "bg-muted/50" : "bg-card"
            )}
        >
            <button
                onClick={() => setIsOpen(!isOpen)}
                className="flex w-full items-center justify-between gap-4 p-4 text-left"
            >
                <span
                    className={cn(
                        "text-lg font-medium transition-colors",
                        isOpen ? "text-foreground" : "text-muted-foreground"
                    )}
                >
                    {question}
                </span>
                <motion.span
                    variants={{
                        open: { rotate: "45deg" },
                        closed: { rotate: "0deg" },
                    }}
                    transition={{ duration: 0.2 }}
                >
                    <Plus
                        className={cn(
                            "h-5 w-5 transition-colors",
                            isOpen ? "text-foreground" : "text-muted-foreground"
                        )}
                    />
                </motion.span>
            </button>
            <motion.div
                initial={false}
                animate={{
                    height: isOpen ? "auto" : "0px",
                    marginBottom: isOpen ? "16px" : "0px"
                }}
                transition={{ duration: 0.3, ease: "easeInOut" }}
                className="overflow-hidden px-4"
            >
                <p className="text-muted-foreground">{answer}</p>
            </motion.div>
        </motion.div>
    );
};
